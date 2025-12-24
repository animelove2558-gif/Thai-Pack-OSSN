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
		'ossnsmilies' => 'ไอคอนอารมณ์',
		'ossn:smilies:admin:settings:compat:title' => 'โหมดความเข้ากันได้ย้อนหลัง (Backward compatibility)',
		'ossn:smilies:admin:settings:compat:note' => '<i class="fa fa-info-circle"></i>
		ให้ปล่อยโหมดนี้ไว้ในสถานะ <b><u>ปิดใช้งาน</u></b> เมื่อเริ่มสร้างเครือข่ายสังคมใหม่ตั้งแต่ต้นด้วย Ossn 4.5 ขึ้นไป<br>
		ปัจจุบันมีชุดอีโมจิ Unicode มากกว่า 1,000 แบบให้ใช้งาน ดังนั้นการใช้สไมลี่แบบเก่า เช่น :) จึงล้าสมัยแล้ว<br>
		เมื่อ <b><u>เปิดใช้งาน</u></b> โหมดความเข้ากันได้ย้อนหลัง รายการสไมลี่แบบเก่าต่อไปนี้จะถูกแทนที่เหมือนเดิม:<br>
		:(&#x1f641;&nbsp;&nbsp;:)&#x1f642;&nbsp;&nbsp;=D&#x1f600;&nbsp;&nbsp;;)&#x1f609;&nbsp;&nbsp;:p&#x1f61b;&nbsp;&nbsp;8)&#x1f60e;&nbsp;&nbsp;o.O&#x1f62f;&nbsp;&nbsp;:O&#x1f632;&nbsp;&nbsp;:*&#x1f618;&nbsp;&nbsp;a:&#x1f607;&nbsp;&nbsp;:h:&#x2764;&nbsp;&nbsp;3:|&#x1f608;&nbsp;&nbsp;u:&#x1f620;&nbsp;&nbsp;:v&#x1f47b;&nbsp;&nbsp;g:&#x1f61f;&nbsp;&nbsp;c:&#x1f62a;<br>
		<br>',
		'ossn:smilies:admin:settings:close_anywhere:title' => 'ปิดกล่องไอคอนอารมณ์โดยคลิกที่ใดก็ได้',
		'ossn:smilies:admin:settings:close_anywhere:note' => '<i class="fa fa-info-circle"></i> ปิดกล่องเลือกไอคอนอารมณ์โดยคลิกที่ส่วนใดก็ได้บนหน้าเว็บ<br><br>',
);
ossn_register_languages('th', $th);