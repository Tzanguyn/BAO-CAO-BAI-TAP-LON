<?php
class tmdt
{
    public function ketnoi()
    {
        // WAMP default: user root with empty password.
        $hostEnv = getenv('DB_HOST');
        $userEnv = getenv('DB_USER');
        $dbEnv = getenv('DB_NAME');

        $host = ($hostEnv !== false && $hostEnv !== '') ? $hostEnv : 'localhost';
        $user = ($userEnv !== false && $userEnv !== '') ? $userEnv : 'root';
        $pass = getenv('DB_PASS');
        $db   = ($dbEnv !== false && $dbEnv !== '') ? $dbEnv : 'baitaplon';

        if ($pass === false) {
            $pass = '';
        }

        $con = mysqli_connect($host, $user, $pass, $db);

        if (!$con) {
            echo "Lỗi kết nối cơ sở dữ liệu. Vui lòng kiểm tra cấu hình DB.";
            exit();
        }

        return $con;
    }
}
?>
