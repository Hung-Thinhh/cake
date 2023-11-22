<?php 
$tintuc = layTintuc(3);
while ($row = mysqli_fetch_assoc($tintuc)){
?>
    <a class="news_topic" href="?idnew=<?php echo $row['id']; ?>" id='id'><?php echo $row['tieude']; ?></a>
<?php } ?>
