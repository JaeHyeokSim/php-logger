<?php

class Logger {

	private $file;

	public function __construct($file) {
		$this->file = $file;
	}

	private function write($level, $message) {

		$date = date('Y-m-d H:i:s');

		$log = "[{$date}] [{$level}] {$message}" . PHP_EOL;

		file_put_contents($this->file, $log, FILE_APPEND);
	}

	public function info($message) {
		$this->write('INFO', $message);
	}

	public function error($message) {
		$this->write('ERROR', $message);
	}
}