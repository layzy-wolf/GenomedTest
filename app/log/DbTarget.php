<?php 
namespace app\log;

use Yii;
use yii\web\Request;
use yii\log\DbTarget as RootDbTarget;
use yii\log\Logger;
use yii\log\LogRuntimeException;
use yii\helpers\VarDumper;
use app\models\Logs;

class DbTarget extends RootDbTarget {

    /** 
     * {@inheritDoc} 
     */
    public function export()
    {
        if ($this->db->getTransaction()) {
            $this->db = clone $this->db;
        }

        foreach ($this->messages as $message) {
            list($text, $level, $category, $timestamp, $ip) = $message;
            if (!is_string($text)) {
                if ($text instanceof \Exception || $text instanceof \Throwable) {
                    $text = (string) $text;
                } else {
                    $text = VarDumper::export($text);
                }
            }

            if (
                Logs::logMessage(
                    $level, 
                    $category, 
                    $timestamp, 
                    $this->getMessagePrefix($text), 
                    $text, 
                    $ip
                )
            ) {
                continue;
            }
            throw new LogRuntimeException('Unable to export log through database!');
        }
    }

    /** 
     * {@inheritDoc} 
     */
    public function formatMessage($message)
    {
        [$text, $level, $category, $timestamp] = $message;
        $level = Logger::getLevelName($level);
        if (!is_string($text)) {
            // exceptions may not be serializable if in the call stack somewhere is a Closure
            if ($text instanceof \Exception || $text instanceof \Throwable) {
                $text = (string) $text;
            } else {
                $text = VarDumper::export($text);
            }
        }
        $traces = [];
        if (isset($message[5])) {
            foreach ($message[5] as $trace) {
                $traces[] = "in {$trace['file']}:{$trace['line']}";
            }
        }

        $prefix = $this->getMessagePrefix($message);
        return $this->getTime($timestamp) . " {$prefix}[$level][$category] $text"
            . (empty($traces) ? '' : "\n    " . implode("\n    ", $traces));
    }

    /** 
     * {@inheritDoc} 
     */
    public function getMessagePrefix($message)
    {
        if ($this->prefix !== null) {
            return call_user_func($this->prefix, $message);
        }

        if (Yii::$app === null) {
            return '';
        }

        /** @var \yii\web\Session $session */
        $session = Yii::$app->has('session', true) ? Yii::$app->get('session') : null;
        $sessionID = $session && $session->getIsActive() ? $session->getId() : '-';

        return "[$sessionID]";
    }
}