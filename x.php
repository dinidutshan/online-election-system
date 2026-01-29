<?php
session_start();
?>
<?php
include('database.php');
date_default_timezone_set('Asia/Colombo');
$date = date("Y-m-d");
$date_with_time = date("Y-m-d h:i");
?>
<script src="assets/js/sweetalert.min.js"></script>
<?php

if(isset($_POST['register'])){
	$otpnum = $_POST['otpnum'];
	if ($otpnum == $_SESSION['stotp']){

		$nic = $_SESSION['nic'];
        $fnamewithint = $_SESSION['fnamewithint'];
        $genderslct = $_SESSION['genderslct'];
        $districtslct = $_SESSION['districtslct'];
        $mobile = $_SESSION['mobile'];
        $address = $_SESSION['address'];

		$sqli = "insert into register(nic,fname,gender,address,district,phone) values('$nic','$fnamewithint','$genderslct','$address','$districtslct',$mobile)";
		if($conn->query($sqli) === TRUE){
			$_SESSION['sussessReg'] = 0;
			header("Location:registration");
		}
	}
	else{
		
		//echo "<script>window.history.back()</script>";
	}
}

if(isset($_POST['select_first_vote'])){
    $first_vote_id = $_POST['first_vote'];
    $_SESSION['first_vote_id'] = $first_vote_id;
    header("Location:second_vote");
}
if(isset($_POST['select_second_vote'])){
    $second_vote_id = $_POST['first_vote'];
    $_SESSION['second_vote_id'] = $second_vote_id;
    header("Location:third_vote");
}
if(isset($_POST['select_third_vote'])){
    $third_vote_id = $_POST['first_vote'];
    $_SESSION['third_vote_id'] = $third_vote_id;
    header("Location:submit_vote");
}
if(isset($_GET['clear_sessions'])){
    session_destroy();
    header("Location:index");
}

if(isset($_POST['confirm'])){
    $nic = $_POST['nic'];
    $sql = "SELECT * FROM voters WHERE nic = '{$nic}'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $status = $row['status'];
            if($status == "voted"){
                $_SESSION['alreadyVoted'] = 0;
                echo "<script>window.history.back()</script>";
            }
            else if($status == "pending_vote"){
                $_SESSION['user_nic'] = $nic;
                header("Location:index");
            }
        }
    }
    else{
        $_SESSION['notRegisterd'] = 0;
        echo "<script>window.history.back()</script>";
    }     
}

if(isset($_GET['submitvote'])){
    if(isset($_SESSION['party_id'])){
        $pid = $_SESSION['party_id'];
        $sql = "SELECT * FROM votes WHERE pid = {$pid}";
        $result = $conn->query($sql);
        if ($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $count = $row['count'] + 1;
                $sqli = "UPDATE votes SET count = $count WHERE pid = {$pid}";
            }
        }
        else{
            $sqli = "INSERT INTO votes(pid,count) VALUES($pid,1)";
        }
        if($conn->query($sqli) === TRUE){
            
        }
        unset($_SESSION['party_id']);
    }
    if(isset($_SESSION['first_vote_id'])){
        $fid = $_SESSION['first_vote_id'];
        $sql = "SELECT * FROM votes WHERE candidate_id = {$fid}";
        $result = $conn->query($sql);
        if ($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $count = $row['f_count'] + 1;
                $sqli = "UPDATE votes SET f_count = $count WHERE candidate_id = {$fid}";
            }
        }
        else{
            $sqli = "INSERT INTO votes(candidate_id,f_count) VALUES($fid,1)";
        }
        if($conn->query($sqli) === TRUE){
            
        }
        unset($_SESSION['first_vote_id']);
    }
    if(isset($_SESSION['second_vote_id'])){
        $sid = $_SESSION['second_vote_id'];
        $sql = "SELECT * FROM votes WHERE candidate_id = {$sid}";
        $result = $conn->query($sql);
        if ($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $count = $row['s_count'] + 1;
                $sqli = "UPDATE votes SET s_count = $count WHERE candidate_id = {$sid}";
            }
        }
        else{
            $sqli = "INSERT INTO votes(candidate_id,s_count) VALUES($sid,1)";
        }
        if($conn->query($sqli) === TRUE){
            
        }
        unset($_SESSION['second_vote_id']);
    }
    if(isset($_SESSION['third_vote_id'])){
        $tid = $_SESSION['third_vote_id'];
        $sql = "SELECT * FROM votes WHERE candidate_id = {$tid}";
        $result = $conn->query($sql);
        if ($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $count = $row['t_count'] + 1;
                $sqli = "UPDATE votes SET t_count = $count WHERE candidate_id = {$tid}";
            }
        }
        else{
            $sqli = "INSERT INTO votes(candidate_id,t_count) VALUES($tid,1)";
        }
        if($conn->query($sqli) === TRUE){
            
        }
        unset($_SESSION['third_vote_id']);
    }
    $nic = $_SESSION['user_nic'];
    $sqli = "UPDATE voters SET status = 'voted' WHERE nic = '{$nic}'";
    if($conn->query($sqli) === TRUE){
        unset($_SESSION['user_nic']);
        $_SESSION['successfullyvoted'] = 1;
        header("Location:index");       
    }
}

?>
<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>