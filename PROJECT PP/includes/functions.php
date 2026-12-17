<?php
session_start();

function get_safe_value($con, $str)
{
    if ($str != '') {
        $str = trim($str);
        return mysqli_real_escape_string($con, $str);
    }
    return '';
}

function redirect($url)
{
?>
    <script>
        window.location.href = '<?php echo $url; ?>';
    </script>
    <?php
    exit();
}

function check_login($con)
{
    if (isset($_SESSION['USER_ID'])) {
        return true;
    }
    else {
        return false;
    }
}

function is_admin()
{
    if (isset($_SESSION['USER_ROLE']) && $_SESSION['USER_ROLE'] == 'admin') {
        return true;
    }
    return false;
}

function get_stores($con)
{
    $sql = "SELECT * FROM stores ORDER BY name ASC";
    return mysqli_query($con, $sql);
}

function get_store_name($con, $store_id)
{
    $res = mysqli_query($con, "SELECT name FROM stores WHERE id='$store_id'");
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        return $row['name'];
    }
    return 'Unknown Store';
}
?>
