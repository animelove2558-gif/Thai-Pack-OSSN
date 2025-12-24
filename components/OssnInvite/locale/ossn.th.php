<?php
/**
 * Open Source Social Network
 *
 * @package   Open Source Social Network
 * @author    Open Source Social Network Core Team <info@openteknik.com>
 * @copyright (C) OpenTeknik LLC
 * @license   Open Source Social Network License (OSSN LICENSE)  http://www.opensource-socialnetwork.org/licence
 * @link      https://www.opensource-socialnetwork.org/
 */
$th = array(
	'com:ossn:invite' => 'เชิญ',			
	'com:ossn:invite:friends' => 'เชิญเพื่อน',
	'com:ossn:invite:friends:note' => 'เพื่อเชิญเพื่อนเข้าร่วมเครือข่ายนี้กับคุณ ให้ป้อนที่อยู่อีเมลของพวกเขาและข้อความสั้นๆ พวกเขาจะได้รับอีเมลที่มีคำเชิญของคุณ',
	'com:ossn:invite:emails:note' => 'ที่อยู่อีเมล (คั่นด้วยเครื่องหมายจุลภาค)',
	'com:ossn:invite:emails:placeholder' => 'smith@example.com, john@example.com',
	'com:ossn:invite:message' => 'ข้อความ',
		
    	'com:ossn:invite:mail:subject' => 'คำเชิญเข้าร่วม %s',	
    	'com:ossn:invite:mail:message' => 'คุณได้รับเชิญให้เข้าร่วม %s โดย %s พวกเขาได้แนบข้อความดังต่อไปนี้:

%s

เพื่อเข้าร่วม คลิกที่ลิงก์ต่อไปนี้:

%s

ลิงก์โปรไฟล์: %s
',	
	'com:ossn:invite:mail:message:default' => 'สวัสดี,

ฉันต้องการเชิญคุณเข้าร่วมเครือข่ายของฉันที่ %s

ลิงก์โปรไฟล์ : %s

ขอแสดงความนับถือ
%s',
	'com:ossn:invite:sent' => 'เชิญเพื่อนของคุณแล้ว ส่งคำเชิญ: %s',
	'com:ossn:invite:wrong:emails' => 'ที่อยู่ต่อไปนี้ไม่ถูกต้อง: %s',
	'com:ossn:invite:sent:failed' => 'ไม่สามารถเชิญที่อยู่ต่อไปนี้: %s',
	'com:ossn:invite:already:members' => 'ที่อยู่ต่อไปนี้เป็นสมาชิกอยู่แล้ว: %s',
	'com:ossn:invite:empty:emails' => 'กรุณาเพิ่มที่อยู่อีเมลอย่างน้อยหนึ่งรายการ',
);
ossn_register_languages('th', $th);