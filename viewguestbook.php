<?php
// Connect to server and select database.
include("config.php");

$sql = "SELECT * FROM guestbook";
$objQuery = mysqli_query($objCon, $sql);
?>

<table width="400" border="0" align="center" cellpadding="0" cellspacing="1" bgcolor="#CCCCCC">
  <tr>
    <td>
      <table width="400" border="0" cellpadding="3" cellspacing="1" bgcolor="#FFFFFF">
        <?php
        while($rows = mysqli_fetch_array($objQuery)) {
        ?>
          <tr>
            <td width="117">ID</td>
            <td width="14">:</td>
            <td width="357"><?php echo $rows['id']; ?></td>
          </tr>
          <tr>
            <td>Name</td>
            <td>:</td>
            <td><?php echo $rows['name']; ?></td>
          </tr>
          <tr>
            <td>Email</td>
            <td>:</td>
            <td><?php echo $rows['email']; ?></td>
          </tr>
          <tr>
            <td valign="top">Comment</td>
            <td valign="top">:</td>
            <td><?php echo $rows['comment']; ?></td>
          </tr>
          <tr>
            <td valign="top">Date/Time</td>
            <td valign="top">:</td>
            <td><?php echo $rows['datetime']; ?></td>
          </tr>
          <tr>
            <td colspan="3"><hr></td> </tr>
        <?php
        }
        ?>
      </table>
    </td>
  </tr>
</table>