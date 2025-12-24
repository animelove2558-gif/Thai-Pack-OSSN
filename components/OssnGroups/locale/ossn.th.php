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
    'groups' => 'กลุ่ม',
    'add:group' => 'เพิ่มกลุ่ม',
    'requests' => 'คำขอ',

    'members' => 'สมาชิก',
    'member:add:error' => 'เกิดข้อผิดพลาด! กรุณาลองใหม่ภายหลัง',
    'member:added' => 'อนุมัติคำขอเป็นสมาชิกแล้ว!',

    'member:request:deleted' => 'ปฏิเสธคำขอเป็นสมาชิกแล้ว!',
    'member:request:delete:fail' => 'ไม่สามารถปฏิเสธคำขอเป็นสมาชิกได้! กรุณาลองใหม่ภายหลัง',
    'membership:cancel:succes' => 'ยกเลิกคำขอเป็นสมาชิกแล้ว!',
    'membership:cancel:fail' => 'ไม่สามารถยกเลิกคำขอเป็นสมาชิกได้! กรุณาลองใหม่ภายหลัง',

    'group:added' => 'สร้างกลุ่มสำเร็จ!',
    'group:add:fail' => 'ไม่สามารถสร้างกลุ่มได้! กรุณาลองใหม่ภายหลัง',

    'memebership:sent' => 'ส่งคำขอสำเร็จ!',
    'memebership:sent:fail' => 'ไม่สามารถส่งคำขอได้! กรุณาลองใหม่ภายหลัง',

    'group:updated' => 'อัปเดตกลุ่มแล้ว!',
    'group:update:fail' => 'ไม่สามารถอัปเดตกลุ่มได้! กรุณาลองใหม่ภายหลัง',

    'group:name' => 'ชื่อกลุ่ม',
    'group:desc' => 'คำอธิบายกลุ่ม',
    'privacy:group:public' => 'ทุกคนสามารถเห็นกลุ่มนี้และโพสต์ต่างๆ ได้ เฉพาะสมาชิกเท่านั้นที่สามารถโพสต์ในกลุ่มนี้ได้',
    'privacy:group:close' => 'ทุกคนสามารถเห็นกลุ่มนี้ได้ เฉพาะสมาชิกเท่านั้นที่สามารถโพสต์และดูโพสต์ได้',

    'group:memb:remove' => 'ลบออก',
    'group:memb:make:owner' => 'แต่งตั้งเป็นเจ้าของกลุ่ม',
    'group:memb:make:owner:confirm' => 'โปรดทราบ! การกระทำนี้จะทำให้ >> %s << เป็นเจ้าของกลุ่มคนใหม่ และคุณจะเสียสิทธิ์ผู้ดูแลกลุ่มทั้งหมด คุณแน่ใจหรือไม่ที่จะดำเนินการต่อ?',
    'group:memb:make:owner:admin:confirm' => 'โปรดทราบ! การกระทำนี้จะทำให้ >> %s << เป็นเจ้าของกลุ่มคนใหม่ และเจ้าของเดิมจะเสียสิทธิ์ผู้ดูแลกลุ่มทั้งหมด คุณแน่ใจหรือไม่ที่จะดำเนินการต่อ?',
	
    'leave:group' => 'ออกจากกลุ่ม',
    'join:group' => 'เข้าร่วมกลุ่ม',
    'total:members' => 'สมาชิกทั้งหมด',
    'group:members' => "สมาชิก (%s)",
    'view:all' => 'ดูทั้งหมด',
    'member:requests' => 'คำขอ (%s)',
    'about:group' => 'เกี่ยวกับกลุ่ม',
    'cancel:membership' => 'ยกเลิกการเป็นสมาชิก',

    'no:requests' => 'ไม่มีคำขอ',
    'approve' => 'อนุมัติ',
    'decline' => 'ปฏิเสธ',
    'search:groups' => 'ค้นหากลุ่ม',

    'close:group:notice' => 'เข้าร่วมกลุ่มนี้เพื่อดูโพสต์ รูปภาพ และความคิดเห็น',
    'closed:group' => 'กลุ่มปิด',
    'group:admin' => 'ผู้ดูแล',
	
	'title:access:private:group' => 'โพสต์กลุ่ม',

	// #186 group join request message var1 = user, var2 = name of group
	'ossn:notifications:group:joinrequest' => '%s ได้ขอเข้าร่วม %s',
	'ossn:group:by' => 'โดย:',
	
	'group:deleted' => 'กลุ่มและเนื้อหาของกลุ่มถูกลบแล้ว',
	'group:delete:fail' => 'ไม่สามารถลบกลุ่มได้',

	'group:delete:cover' => 'ลบภาพปก',
	'group:delete:cover:error' => 'เกิดข้อผิดพลาดขณะลบภาพปก',
	'group:delete:cover:success' => 'ลบภาพปกสำเร็จแล้ว',
	'group:my' => 'กลุ่มของฉัน',
);
ossn_register_languages('th', $th);