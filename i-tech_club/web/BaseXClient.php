<?php

class Session {
    private $socket;
    private $buffer = "";
    private $bpos = 0;
    private $bsize = 0;
    public $info = "";

    public function __construct($host, $port, $username, $password) {
        $this->socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
        if (!$this->socket || !socket_connect($this->socket, $host, $port)) {
            throw new Exception("Can't connect to BaseX Server. Please ensure BaseX Server is running on port $port.");
        }
        
        $this->readString();
        $this->send($username);
        $this->send($password);
        
        if (socket_read($this->socket, 1) !== "\x00") {
            throw new Exception("Access denied. Check your BaseX username or password.");
        }
    }

    public function execute($com) {
        $this->send($com);
        $result = $this->readString();
        $this->info = $this->readString();
        if ($this->status() !== 0) {
            throw new Exception($this->info);
        }
        return $result;
    }

    public function query($q) {
        return new Query($this, $q);
    }

    public function close() {
        if ($this->socket) {
            socket_close($this->socket);
        }
    }

    private function send($str) {
        socket_write($this->socket, $str . "\x00");
    }

    public function readString() {
        $com = "";
        while (true) {
            if ($this->bpos >= $this->bsize) {
                $recv_buffer = "";
                $this->bsize = socket_recv($this->socket, $recv_buffer, 4096, 0);
                $this->buffer = $recv_buffer;
                $this->bpos = 0;
                if ($this->bsize === false || $this->bsize == 0) return $com;
            }
            
            $char = substr($this->buffer, $this->bpos, 1);
            $this->bpos++;
            
            if ($char === "\x00") return $com;
            $com .= $char;
        }
    }

    public function status() {
        return ord(socket_read($this->socket, 1));
    }
}

class Query {
    private $session, $id;

    public function __construct($session, $q) {
        $this->session = $session;
        $this->id = $this->exec("\x00", $q);
    }

    public function execute() {
        return $this->exec("\x05", $this->id);
    }

    public function close() {
        $this->exec("\x02", $this->id);
    }

    private function exec($cmd, $arg) {
        socket_write($this->session->socket, $cmd . $arg . "\x00");
        $result = $this->session->readString();
        if ($this->session->status() !== 0) {
            throw new Exception($this->session->readString());
        }
        return $result;
    }
}
?>