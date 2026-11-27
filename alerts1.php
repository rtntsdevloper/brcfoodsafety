 <?php

  $con1 = mysqli_connect('www.rtnts.com', 'rtntsco1', 'Rtnts@#76');


  $rv1 = mysqli_select_db($con1, 'rtntsco1_bare');
  $sql = mysqli_query($con1, "
 ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;  
  ");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_chowkdee');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_conceptpbrc');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;
");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_dolc');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_dolcunit17');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");










  $rv1 = mysqli_select_db($con1, 'rtntsco1_disottobrc');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;


");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_dellapasta');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_finemed');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_freshfoods');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_freshpasta');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");
  $rv1 = mysqli_select_db($con1, 'rtntsco1_freshpastas');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_fwpmbrc');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;
;;
");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_icu');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_jdmeats');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");
  $rv1 = mysqli_select_db($con1, 'rtntsco1_jdmunit17');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_mahaprasad');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_marshwood');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");
  $rv1 = mysqli_select_db($con1, 'rtntsco1_maize');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_nichebakery');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");
  $rv1 = mysqli_select_db($con1, 'rtntsco1_noormahal');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");
  $rv1 = mysqli_select_db($con1, 'rtntsco1_rastoo');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_sncl');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");
  $rv1 = mysqli_select_db($con1, 'rtntsco1_sanamvrosia');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;
;
");





  $rv1 = mysqli_select_db($con1, 'rtntsco1_savoursmiths');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_sufan');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");





  $rv1 = mysqli_select_db($con1, 'rtntsco1_sounas');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");
  $rv1 = mysqli_select_db($con1, 'rtntsco1_mlmeats');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_sweetduet');
  $sql = mysqli_query($con1, "
ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");


  $rv1 = mysqli_select_db($con1, 'rtntsco1_takfoods');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");

  $rv1 = mysqli_select_db($con1, 'rtntsco1_ticcobrc');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");



  $rv1 = mysqli_select_db($con1, 'rtntsco1_tastybakery');
  $sql = mysqli_query($con1, "

ALTER TABLE `saveques` ADD `sign` VARCHAR(255) NOT NULL AFTER `absence_reason`, ADD `Returning_to_work` VARCHAR(255) NOT NULL AFTER `sign`;

");;




  ?>
											 