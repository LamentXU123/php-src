--TEST--
Bug #51056 (fread() on blocking stream will block even if data is available)
--FILE--
<?php

$serverCode = <<<'CODE'
$server = stream_socket_server('tcp://127.0.0.1:0');
phpt_notify_server_start($server);

$conn = stream_socket_accept($server);
stream_set_timeout($conn, 10);

fwrite($conn, "Hello 1\n"); // 8 bytes
if (fread($conn, 1) !== ".") {
    throw new RuntimeException("Client did not read the first chunk");
}
fwrite($conn, str_repeat('a', 300)."\n"); // 301 bytes
if (fread($conn, 1) !== ".") {
    throw new RuntimeException("Client did not read the second chunk");
}
fwrite($conn, "Hello 1\n"); // 8 bytes

fclose($conn);
fclose($server);
CODE;

$clientCode = <<<'CODE'

$fp = fsockopen("tcp://{{ ADDR }}");

$totalBytes = 0;
while (!feof($fp)) {
    $data = fread($fp, 256);
    $bytes = strlen($data);
    if ($bytes > 0) {
        printf("fread read %d bytes\n", $bytes);
        $totalBytes += $bytes;
        /* Acknowledge each complete chunk before the server sends the next one. */
        if ($totalBytes === 8 || $totalBytes === 309) {
            fwrite($fp, ".");
        }
    }
}
CODE;

include sprintf("%s/../../../openssl/tests/ServerClientTestCase.inc", __DIR__);
ServerClientTestCase::getInstance()->run($clientCode, $serverCode);

?>
--EXPECT--
fread read 8 bytes
fread read 256 bytes
fread read 45 bytes
fread read 8 bytes
