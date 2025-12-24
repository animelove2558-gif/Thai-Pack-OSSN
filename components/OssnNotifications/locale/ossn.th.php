<?php
/**
 * Open Source Social Network
 *
 * @package   Open Source Social Network (OSSN)
 * @author    OSSN Core Team <info@openteknik.com>
 * @copyright (C) OpenTeknik LLC
 * @license   Open Source Social Network License (OSSN LICENSE)  http://www.opensource-socialnetwork.org/licence
 * @link      https://www.opensource-socialnetwork.org/
 */

$th = array(
	'ossnnotifications' => 'การแจ้งเตือน',
    'ossn:notifications:comments:post' => "%s ได้แสดงความคิดเห็นในโพสต์",
    'ossn:notifications:like:post' => "%s ถูกใจโพสต์ของคุณ",
    'ossn:notifications:like:annotation' => "%s ถูกใจความคิดเห็นของคุณ",
    'ossn:notifications:like:entity:file:ossn:aphoto' => "%s ถูกใจรูปภาพของคุณ",
    'ossn:notifications:comments:entity:file:ossn:aphoto' => '%s ได้แสดงความคิดเห็นในรูปภาพของคุณ',
    'ossn:notifications:wall:friends:tag' => '%s แท็กคุณในโพสต์',
    'ossn:notification:are:friends' => 'คุณเป็นเพื่อนกันแล้ว!',
    'ossn:notifications:comments:post:group:wall' => "%s ได้แสดงความคิดเห็นในโพสต์ของกลุ่ม",
    'ossn:notifications:like:entity:file:profile:photo' => "%s ถูกใจรูปโปรไฟล์ของคุณ",
	'ossn:notifications:comments:entity:file:profile:photo' => "%s ได้แสดงความคิดเห็นในรูปโปรไฟล์ของคุณ",
    'ossn:notifications:like:entity:file:profile:cover' => "%s ถูกใจภาพปกของคุณ",
    'ossn:notifications:comments:entity:file:profile:cover' => "%s ได้แสดงความคิดเห็นในภาพปกของคุณ",

    'ossn:notifications:like:post:group:wall' => '%s ถูกใจโพสต์ของคุณ',
	
    'ossn:notification:delete:friend' => 'ลบคำขอเป็นเพื่อนแล้ว!',
    'notifications' => 'การแจ้งเตือน',
    'see:all' => 'ดูทั้งหมด',
    'friend:requests' => 'คำขอเป็นเพื่อน',
    'ossn:notifications:friendrequest:confirmbutton' => 'ยืนยัน',
    'ossn:notifications:friendrequest:denybutton' => 'ปฏิเสธ',
	
    'ossn:notification:mark:read:success' => 'ทำเครื่องหมายว่าอ่านแล้วทั้งหมดสำเร็จ',
    'ossn:notification:mark:read:error' => 'ไม่สามารถทำเครื่องหมายว่าอ่านแล้วทั้งหมด',
    
    'ossn:notifications:mark:as:read' => 'ทำเครื่องหมายว่าอ่านแล้วทั้งหมด',
	'ossn:notifications:admin:settings:close_anywhere:title' => 'ปิดหน้าต่างแจ้งเตือนโดยคลิกที่ใดก็ได้',
	'ossn:notifications:admin:settings:close_anywhere:note' => '<i class="fa fa-info-circle"></i> ปิดหน้าต่างแจ้งเตือนใดๆ โดยการคลิกที่ส่วนใดก็ได้ของหน้า<br><br>',
	
	'ossn:notifications:comments:entity:file:profile:photo:someone' => "%s ได้แสดงความคิดเห็นในรูปโปรไฟล์",	
    'ossn:notifications:comments:entity:file:profile:cover:someone' => "%s ได้แสดงความคิดเห็นในภาพปก",
	'ossn:notifications:comments:entity:file:ossn:aphoto:someone' => '%s ได้แสดงความคิดเห็นในรูปภาพ',	
	
	'ossn:notifications:admin:settings:checkintervals:title' => 'เวลาตรวจสอบการแจ้งเตือนอัตโนมัติ (ค่าเริ่มต้น 60 วินาที)', 
);
ossn_register_languages('th', $th);
