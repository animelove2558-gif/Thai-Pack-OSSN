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
 
error_log('loading main taiwan language file...');


$th = array(
    'home' => 'หน้าหลัก',
    'site:index' => 'ยินดีต้อนรับ',
    'news:feed' => 'ฟีดข่าว',
    'new:feed' => 'ฟีดข่าว',
    'photos:ossn' => 'รูปภาพ',
    'admin:view:site' => 'ดูเว็บไซต์',
    
    'home:top:heading' => "ยินดีต้อนรับสู่ %s! เข้าร่วมตอนนี้เพื่อหาเพื่อนใหม่ สร้างกลุ่ม เพิ่มรูปภาพ และอื่นๆ อีกมากมาย",
    'create:account' => 'สร้างบัญชีผู้ใช้',
    'its:free' => "ฟรีและจะเป็นเช่นนั้นตลอดไป",
        
    'copyright' => '&copy; ลิขสิทธิ์',
    'powered' => 'Powered by the Open Source Social Network.',
    
    'name' => 'ชื่อ',
    'birthdate' => 'วันเกิด',
    'first:name' => 'ชื่อจริง',
    'last:name' => 'นามสกุล',
    'email' => 'อีเมล',
    'email:again' => 'ป้อนอีเมลอีกครั้ง',
    'username' => 'ชื่อผู้ใช้',
    'password' => 'รหัสผ่าน',
    'day' => 'วัน',
    'month' => 'เดือน',
    'year' => 'ปี',
    'male' => 'ชาย',
    'female' => 'หญิง',
    'account:create:notice' => 'โดยการคลิกสร้างบัญชี คุณยอมรับ',
    'gender' => 'เพศ',
    
    'account:settings' => 'การตั้งค่าบัญชี',
    'page:error' => 'ไม่พบหน้าเว็บ!',
    'page:error:text' => 'หน้าที่คุณขอไม่สามารถใช้งานได้หรืออาจถูกลบไปแล้ว',
    'page:error:heading' => '404',
    
    'search:users' => 'ผู้คน',
    'admin:logout' => 'ออกจากระบบ',
    'logout' => 'ออกจากระบบ',
    
    'admin:components' => 'ส่วนประกอบ',
    'admin:dashboard' => 'แดชบอร์ด',
    'admin:install' => 'ตัวติดตั้ง',
    'admin:themes' => 'ธีม',
    'admin:basic' => 'พื้นฐาน',
    'admin:cache' => 'แคช',
    'admin:mode' => 'โหมด',
    'configure' => 'กำหนดค่า',
    'admin:help' => 'ช่วยเหลือ',
    'admin:support' => 'สนับสนุน',
    
    'ossn:update:check:error' => 'ข้อผิดพลาด',
    
    'upload' => 'อัปโหลด',
    'save' => 'บันทึก',
    'add' => 'เพิ่ม',
    'edit' => 'แก้ไข',
    'search' => 'ค้นหา',
    'delete' => 'ลบ',
    
    'admin:users' => 'รายชื่อผู้ใช้',
    'admin:add:user' => 'เพิ่มผู้ใช้',
    'admin:user:deleted' => 'ผู้ใช้ถูกลบแล้ว!',
    'admin:user:delete:error' => 'ไม่สามารถลบผู้ใช้ได้ กรุณาลองใหม่ภายหลัง',
    
    'type' => 'ประเภท',
    'normal' => 'ปกติ',
    'admin' => 'ผู้ดูแลระบบ',
    
    'lastlogin' => 'เข้าสู่ระบบล่าสุด',
    
    'my:version' => 'เวอร์ชัน OSSN ของฉัน',
    'online:users' => 'ผู้ใช้ออนไลน์',
    'themes' => 'ธีม',
    'users' => 'ผู้ใช้',
    'components' => 'ส่วนประกอบ',
    'available:updates' => 'การอัปเดตที่มี',
    'website:name' => 'ชื่อเว็บไซต์',
    'owner:email' => 'อีเมลเจ้าของ',
    'default:lang' => 'ภาษาเริ่มต้น',
    
    'timeline' => 'ไทม์ไลน์',
    'photos' => 'รูปภาพ',
    'friends' => 'เพื่อน',
    'links' => 'ลิงก์',
    'ossn:add:user:mail:subject' => "%s กรุณายืนยันที่อยู่อีเมลของคุณสำหรับ %s!",
    'ossn:add:user:mail:body' => "ก่อนที่คุณจะเริ่มใช้งาน %s คุณต้องยืนยันที่อยู่อีเมลของคุณ\n\nกรุณายืนยันอีเมลโดยคลิกที่ลิงก์ด้านล่าง:\n\n%s\n\nคุณสามารถคัดลอกและวางที่อยู่ไปยังเบราว์เซอร์ของคุณด้วยตนเองในกรณีที่ลิงก์ไม่ทำงาน\n\n%s",
    'user:friends' => 'เพื่อน',
    'user:account:validated' => 'บัญชีได้รับการตรวจสอบแล้ว!',
    'user:account:validate:fail' => 'ไม่สามารถตรวจสอบบัญชีได้! กรุณาลองใหม่ภายหลัง',
    
    'cache:enabled' => 'เปิดใช้งานแคชแล้ว!',
    'cache:disabled' => 'ปิดใช้งานแคชแล้ว!',
    'cache:enable' => 'เปิดใช้งานแคช',
    'cache:disable' => 'ปิดใช้งานแคช',
    
    'cache:1' => 'เปิดใช้งาน',
    'cache:0' => 'ปิดใช้งาน',
    'cache:notice' => 'จัดเก็บไฟล์ CSS และ JavaScript ในแคชเพื่อปรับปรุงประสิทธิภาพเว็บไซต์',
    
    'theme:install:notice' => 'อัปโหลดแพ็คเกจธีม .zip ที่ถูกต้อง',
    'com:install:notice' => 'อัปโหลดแพ็คเกจส่วนประกอบ .zip ที่ถูกต้อง',
    
    'login:error' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!',
    'login:error:sub' => "เราไม่สามารถให้คุณเข้าสู่ระบบได้ กรุณาตรวจสอบชื่อผู้ใช้หรือรหัสผ่านแล้วลองอีกครั้ง",
    'login:success' => 'คุณเข้าสู่ระบบแล้ว!',
    
    'ossn:com:installer:create:tmpdir:error' => 'ไม่สามารถสร้างไดเรกทอรีข้อมูลชั่วคราว', 
    'ossn:com:installer:upload:error' => 'เกิดข้อผิดพลาดระหว่างการอัปโหลด: %s',
    'ossn:com:installer:version:error' => 'ส่วนประกอบนี้ต้องการ OSSN %s หรือสูงกว่า',
    'ossn:com:installer:remove:comdir:error' => 'ติดตั้งส่วนประกอบแล้ว - กรุณาลบออกจากรายการในหน้าส่วนประกอบก่อน',
    'ossn:com:installer:create:comdir:error' => 'ไม่สามารถคัดลอกไฟล์ไปยังไดเรกทอรีส่วนประกอบ',
    'ossn:com:installer:xml:incomplete:error' => 'ไฟล์คำอธิบายส่วนประกอบหายไปหรือไม่สมบูรณ์',
    'ossn:com:installer:zip:incomplete:error' => 'ไฟล์ zip-archive ของส่วนประกอบไม่สมบูรณ์',
    'ossn:com:installer:open:zip:error' => 'ไม่สามารถเปิดไฟล์ zip-archive ของส่วนประกอบ',
    'ossn:com:installer:move:uploaded:file:error' => 'ไฟล์ zip-archive ไม่ถูกต้อง',
    'ossn:com:installer:com:installation:success' => 'อัปโหลดส่วนประกอบแล้ว คุณสามารถเปิดใช้งานได้จากหน้าส่วนประกอบ',

    'ossn:theme:installer:create:tmpdir:error' => 'ไม่สามารถสร้างไดเรกทอรีข้อมูลชั่วคราว', 
    'ossn:theme:installer:upload:error' => 'เกิดข้อผิดพลาดระหว่างการอัปโหลด: %s',
    'ossn:theme:installer:version:error' => 'ธีมนี้ต้องการ OSSN %s หรือสูงกว่า',
    'ossn:theme:installer:remove:themedir:error' => 'ธีมนี้ได้รับการติดตั้งแล้ว - กรุณาลบออกจากรายการในหน้าธีมก่อน',
    'ossn:theme:installer:create:themedir:error' => 'ไม่สามารถคัดลอกไฟล์ไปยังไดเรกทอรีธีม',
    'ossn:theme:installer:xml:incomplete:error' => 'ไฟล์คำอธิบายธีมหายไปหรือไม่สมบูรณ์',
    'ossn:theme:installer:zip:incomplete:error' => 'ไฟล์ zip-archive ของธีมไม่สมบูรณ์',
    'ossn:theme:installer:open:zip:error' => 'ไม่สามารถเปิดไฟล์ zip-archive ของธีม',
    'ossn:theme:installer:move:uploaded:file:error' => 'ไฟล์ zip-archive ไม่ถูกต้อง',
    'ossn:theme:installer:theme:installation:success' => 'อัปโหลดธีมแล้ว คุณสามารถเปิดใช้งานได้จากหน้าธีม',
    
    'settings:saved' => 'บันทึกการตั้งค่าแล้ว',
    'com:deleted' => 'ลบส่วนประกอบแล้ว!',
    'com:delete:error' => 'ไม่สามารถลบส่วนประกอบได้! กรุณาลองใหม่ภายหลัง',
    'com:disabled' => 'ปิดใช้งานส่วนประกอบแล้ว!',
    'com:enabled' => 'เปิดใช้งานส่วนประกอบแล้ว!',
    'com:pref' => 'คุณต้องการเก็บการตั้งค่าสำหรับส่วนประกอบนี้หรือไม่? หากคุณกำลังอัปเดตส่วนประกอบ แนะนำให้เก็บการตั้งค่าไว้ กด ตกลง เพื่อเก็บไว้ กด ยกเลิก เพื่อลบการตั้งค่า',
	
    'theme:delete:active' => 'ไม่สามารถลบธีมที่ใช้งานอยู่ได้',
    'theme:deleted' => 'ลบธีมแล้ว',
    'theme:delete:error' => 'ไม่สามารถลบธีมได้! กรุณาลองใหม่ภายหลัง',
    'theme:enabled' => 'เปิดใช้งานธีมแล้ว!',
    'theme:installed' => 'ติดตั้งธีมแล้ว!',
    'theme:install:error' => 'การติดตั้งล้มเหลว ตรวจสอบให้แน่ใจว่าเข้ากันได้กับเวอร์ชัน OSSN ที่คุณใช้',
    
    'fields:require' => 'จำเป็นต้องกรอกทุกช่อง!',
    'username:error' => 'ชื่อผู้ใช้ไม่ถูกต้อง กรุณาใช้ตัวอักษรและตัวเลขเท่านั้นเมื่อกรอกข้อมูล ตรวจสอบให้แน่ใจว่าไม่มีช่องว่างหรืออักขระพิเศษ อนุญาตเฉพาะตัวอักษร A-Z และตัวเลข 0-9 ชื่อผู้ใช้ต้องมีอย่างน้อย 5 ตัวอักษร',
    'password:error' => 'รหัสผ่านต้องมีมากกว่า 5 ตัวอักษร',
    'account:created' => 'บัญชีของคุณถูกสร้างเรียบร้อยแล้ว',
    'account:create:error:admin' => 'การลงทะเบียนบัญชีล้มเหลว! กรุณาลองใหม่ภายหลัง',
    'user:updated' => 'อัปเดตผู้ใช้แล้ว!',
    'logged:out' => 'คุณออกจากระบบแล้ว!',
    'username:inuse' => 'ชื่อผู้ใช้นี้ถูกใช้ไปแล้ว กรุณาเลือกชื่ออื่น',
    'email:inuse' => 'ที่อยู่อีเมลที่คุณใช้มีอยู่ในฐานข้อมูลของเราแล้ว กรุณาลองใช้อีเมลอื่น',
    'email:invalid' => 'ที่อยู่อีเมลไม่ถูกต้อง! ตรวจสอบให้แน่ใจว่าอีเมลที่คุณป้อนถูกต้อง',
    'email:error:matching' => "ที่อยู่อีเมลไม่ตรงกัน",
    'account:created:email' => "ลงทะเบียนบัญชีของคุณแล้ว! เราได้ส่งอีเมลยืนยันบัญชีไปให้คุณ หากคุณไม่ได้รับอีเมล กรุณาตรวจสอบโฟลเดอร์สแปม/ขยะ",
    
    'administration' => 'การดูแลระบบ',
    
    'privacy' => 'ความเป็นส่วนตัว',
    'close' => 'ปิด',
    'open' => 'เปิด',
    'public' => 'สาธารณะ',
    'friends' => 'เพื่อน',
    'privacy:public:note' => 'ทุกคนสามารถเห็นสิ่งนี้',
    'privacy:friends:note' => 'เฉพาะเพื่อนของคุณเท่านั้นที่เห็นสิ่งนี้',
    
    'add:friend' => 'เพิ่มเพื่อน',
    'cancel:request' => 'ยกเลิกคำขอ',
    'remove:friend' => 'เลิกเป็นเพื่อน',
    'no:friends' => 'ไม่มีเพื่อน',
    'settings' => 'การตั้งค่า',
    'ossn:add:friend:error' => 'ไม่สามารถเพิ่มเพื่อนได้!',
    'ossn:friend:request:submitted' => 'ส่งคำขอเป็นเพื่อนแล้ว',
    
    /* Upgrades */
    'upgrade:file:load:error' => 'ไม่สามารถโหลดไฟล์อัปเกรดได้!',
    'upgrade:success' => "เว็บไซต์ของคุณได้รับการอัปเกรดเป็นรุ่น %s แล้ว",
    'upgrade:failed' => "ไม่สามารถอัปเกรดเว็บไซต์ของคุณเป็นรุ่น %s ได้",
    'upgrade:not:available' => 'ไม่มีการอัปเกรด!',
    
    'site:login' => 'เข้าสู่ระบบ',
    /* Page errors */
    'system:error:title' => 'เกิดข้อผิดพลาดบางอย่าง!',
    'system:error:text' => 'เกิดข้อผิดพลาดบางอย่าง! รีโหลดหน้านี้แล้วลองอีกครั้ง',
    
    /* Password Reset */
    'reset:login' => 'รีเซ็ตรหัสผ่าน',
    'reset:password' => 'รีเซ็ตรหัสผ่านของคุณ',
    'enter:new:password' => 'ป้อนรหัสผ่านใหม่ของคุณด้านล่างแล้วคลิกรีเซ็ต',
    'reset' => 'รีเซ็ต',
    'enter:emai:reset:pwd' => 'ป้อนที่อยู่อีเมลของบัญชีของคุณเพื่อรีเซ็ตรหัสผ่าน',
    'ossn:reset:password:subject' => 'รีเซ็ตรหัสผ่านของคุณ',
    'ossn:reset:password:body' => "สวัสดี %s,
    
กรุณาคลิกที่ลิงก์ด้านล่างเพื่อรีเซ็ตรหัสผ่าน หรือคัดลอกลิงก์และวางลงในแถบที่อยู่ของเบราว์เซอร์:

%s

%s",
    'passord:reset:success' => 'เปลี่ยนรหัสผ่านแล้ว!',
    'passord:reset:fail' => 'ไม่สามารถรีเซ็ตรหัสผ่านได้! กรุณาลองใหม่ภายหลัง',
    'password:reset:email:required' => 'อีเมลต้องไม่ว่างเปล่า!',
    'passord:reset:email:success' => 'คำแนะนำในการรีเซ็ตรหัสผ่านถูกส่งไปยังที่อยู่อีเมลของคุณแล้ว',
    
    'erros:reporting' => 'การรายงานข้อผิดพลาด',
    'erros:off' => 'ปิด',
    'erros:on' => 'เปิด',
    'basic:settings' => 'การตั้งค่าพื้นฐาน',
    
    'ossn:new:version:error' => 'ไม่ทราบ',
    'ossn:version:avaialbe' => "%s",
    
    'ossn:exception:title' => 'เกิดข้อผิดพลาดของระบบ กรุณาลองใหม่ภายหลัง คุณอาจส่งอีเมลรายละเอียดข้อผิดพลาดนี้ไปยังผู้ดูแลระบบที่ %s',
    'ossn:securitytoken:failed' => 'การกระทำที่ร้องขอไม่ถูกต้อง',
    'ossn:component:delete:exception' => 'คุณแน่ใจหรือไม่ว่าต้องการลบส่วนประกอบนี้?',
    'ossn:user:delete:exception' => 'คุณแน่ใจหรือไม่ว่าต้องการลบผู้ใช้นี้?',
    
    //access
    'title:access:1' => 'ส่วนตัว',
    'title:access:2' => 'สาธารณะ',
    'title:access:3' => 'เพื่อน',
    
    'upload:file:error:ini_size' => 'ไฟล์มีขนาดใหญ่เกินไป',
    'upload:file:error:form_size' => 'ไฟล์มีขนาดใหญ่เกินไป',
    'upload:file:error:partial' => 'การอัปโหลดไฟล์ไม่สมบูรณ์',
    'upload:file:error:no_file' => 'ไม่ได้เลือกไฟล์',
    'upload:file:error:no_tmp_dir' => 'ไม่สามารถบันทึกไฟล์ที่อัปโหลด',
    'upload:file:error:cant_write' => 'ไม่สามารถบันทึกไฟล์ที่อัปโหลด',
    'upload:file:error:extension' => 'ไม่สามารถบันทึกไฟล์ที่อัปโหลด',
    'upload:file:error:unknown' => 'การอัปโหลดไฟล์ล้มเหลว',
 	'upload:file:error:multiple' => 'การอัปโหลดล้มเหลว %s จาก %s รายการ',
   
    'ossn:post:size:exceed' => 'การกระทำที่คุณร้องขอเกินขีดจำกัดขนาด',
    
    'admin:com:installer' => 'ตัวติดตั้งส่วนประกอบ',
    'admin:theme:installer' => 'ตัวติดตั้งธีม',
    'admin:cache:settings' => 'การตั้งค่าแคช',
    'admin:user:list' => 'รายชื่อผู้ใช้',
    'admin:edit:user' => 'แก้ไขผู้ใช้',
    'admin:login' => 'เข้าสู่ระบบ',
    'admin:notification:email' => 'อีเมลแจ้งเตือนของเว็บไซต์',
	'admin:email:name' => 'ชื่ออีเมลแจ้งเตือน',
    'notification_email' => 'อีเมลแจ้งเตือน (noreply@domain.com)',
    'owner_email' => 'อีเมลเจ้าของ (mysite@domain.com)',
    'ossn:websitename' => 'ชื่อเว็บไซต์ของคุณ',
    'ossn:user:validation:resend' => 'บัญชีของคุณยังไม่ได้รับการตรวจสอบ! คุณต้องตรวจสอบบัญชีของคุณก่อนเข้าสู่ระบบ อีเมลยืนยันอีกฉบับถูกส่งไปยังที่อยู่อีเมลของคุณแล้ว',
    'site:timepassed:text' => '%s ที่แล้ว',
    // localization of passed time: 16 time elements (even = singular / odd = plural)
    'site:timepassed:data' => 'วินาที|วินาที|นาที|นาที|ชั่วโมง|ชั่วโมง|วัน|วัน|สัปดาห์|สัปดาห์|เดือน|เดือน|ปี|ปี|ทศวรรษ|ทศวรรษ',
    'ossn:notification:no:notification' => 'ไม่มีอะไรจะแสดง',
    'admin:button:enable' => 'เปิดใช้งาน',
    'admin:button:enabled' => 'เปิดใช้งานแล้ว',
    'admin:button:disable' => 'ปิดใช้งาน',
    'admin:button:configure' => 'กำหนดค่า',
    'admin:button:delete' => 'ลบ',
    'admin:component:author' => 'ผู้เขียน',
    'admin:component:website' => 'เว็บไซต์',
    'admin:sidemenu:components' => 'ส่วนประกอบ',
    'admin:sidemenu:themes' => 'ธีม',
    'admin:sidemenu:settings' => 'การตั้งค่าเว็บไซต์',
    'admin:sidemenu:usermanager' => 'ตัวจัดการผู้ใช้',
    'cancel' => 'ยกเลิก',
    'ossn:language:complete' => 'สมบูรณ์',
    'ossn:pagination:first' => 'หน้าแรก',
    'ossn:pagination:last' => 'หน้าสุดท้าย',
    'validate' => 'ตรวจสอบ',
    'admin:users:unvalidated' => 'ผู้ใช้ที่ยังไม่ตรวจสอบ',
    'admin:user:validated' => 'ผู้ใช้ตรวจสอบแล้ว',
    'admin:user:validate:error' => 'ไม่สามารถตรวจสอบผู้ใช้ได้',
    
    //v3.0
    //admin
    'my:files:version' => 'เวอร์ชันไฟล์ OSSN ของฉัน',
    'cache:flush:error' => 'ไม่สามารถล้างแคช ตรวจสอบให้แน่ใจว่าเปิดใช้งานในการตั้งค่าแคช',
    'cache:flushed' => 'ล้างแคชแล้ว',
    'ossn:version' => 'เวอร์ชัน OSSN', 
    'php:extension' => 'ส่วนขยาย PHP',
    'php:version' => 'เวอร์ชัน PHP',
    'php:function' => 'ฟังก์ชัน PHP',
    'admin:old:com' => "ไฟล์ ossn_com.xml ของคุณอิงตาม OSSN เวอร์ชันเก่า กรุณาอัปเดตส่วนประกอบ '%s'",
    'admin:old:theme' => "ไฟล์ ossn_theme.xml ของคุณอิงตาม OSSN เวอร์ชันเก่า กรุณาอัปเดตธีม '%s'",
    'admin:button:disabled' => 'ปิดใช้งานแล้ว',
    'admin:flush:cache' => 'ล้างแคช',
    'admin:com:version' => 'เวอร์ชัน',
    'admin:com:author' => 'ผู้เขียน',
    'admin:com:author:url' => 'URL ผู้เขียน',
    'admin:com:license' => 'ใบอนุญาต',
    'admin:com:requirements' => 'ความต้องการ',
    'admin:com:requirement' => 'ความต้องการ',
    'admin:com:fulfilled' => 'ครบถ้วน',
    'admin:com:used:by' => 'ใช้โดย',
    'ossn:exception:make:sure' => 'คุณแน่ใจหรือไม่?',
    'ossn:premium' => 'รุ่นพรีเมียม',
    'datepicker:days' => "อา, จ, อ, พ, พฤ, ศ, ส",
    'datepicker:months' => "ม.ค., ก.พ., มี.ค., เม.ย., พ.ค., มิ.ย., ก.ค., ส.ค., ก.ย., ต.ค., พ.ย., ธ.ค.",
    'male:gendercolor' => '#01ADEF',
    'female:gendercolor' => '#ED008C',
    'ossn:admin:settings:off' => 'ปิดใช้งาน',
    'ossn:admin:settings:on' => 'เปิดใช้งาน',
    'ossn:admin:settings:saved' => 'บันทึกการตั้งค่าแล้ว!',
    'ossn:admin:settings:save:error' => 'ไม่สามารถบันทึกการตั้งค่าได้! กรุณาตรวจสอบไฟล์ error_log ของคุณ',
    'php:upload_err_ok' => 'อัปโหลดไฟล์แล้ว',
    'php:upload_err_ini_size' => 'ไฟล์ที่อัปโหลดเกินค่า upload_max_filesize ใน php.ini',
    'php:upload_err_form_size' => 'ไฟล์ที่อัปโหลดเกินค่า MAX_FILE_SIZE ที่ระบุในแบบฟอร์ม HTML',
    'php:upload_err_partial' => 'ไฟล์ถูกอัปโหลดเพียงบางส่วน',
    'php:upload_err_no_file' => 'ไม่มีไฟล์ถูกอัปโหลด',
    'php:upload_err_no_tmp_dir' => 'ไม่มีโฟลเดอร์ชั่วคราว',
    'php:upload_err_cant_write' => 'ล้มเหลวในการเขียนไฟล์ลงดิสก์',
    'php:upload_err_extension' => 'ส่วนขยาย PHP หยุดการอัปโหลดไฟล์',
	'php:extension:notfound' => 'ไม่พบส่วนขยาย PHP!',
	
	'admin:basiccache' => 'แคชพื้นฐาน',
	'admin:dcache:note' => "ข้อมูลไดนามิกจะถูกแคชโดยใช้แคชไดนามิก ซึ่งช่วยเร่งการประมวลผลแอปพลิเคชันของคุณ การเปิดใช้งานแคชจะไม่ช่วยหากการเชื่อมต่อเซิร์ฟเวอร์แคชของคุณช้า เนื่องจากจะทำให้แอปพลิเคชันของคุณทำงานช้าลง แนะนำให้ตั้งค่าเซิร์ฟเวอร์แคชบนโฮสต์เดียวกับเครือข่ายสังคมของคุณ กรุณาหลีกเลี่ยงการใช้แคชกับบริการโฮสติ้งที่แชร์ สามารถใช้ระบบแคชได้เพียงระบบเดียวในแต่ละครั้ง",
	'admin:dcache:cachename' => 'ประเภทเซิร์ฟเวอร์แคช',
	'admin:dcache:extension:enabled' => 'เปิดใช้งานส่วนขยายแล้ว',
	'admin:dcache:select:server:type' => 'เลือกประเภทเซิร์ฟเวอร์',
	'admin:dcache:host' => 'โฮสต์',
	'admin:dcache:port' => 'พอร์ต',
	'admin:dcache:username' => 'ชื่อผู้ใช้ (ถ้ามี)',
	'admin:dcache:password' => 'รหัสผ่าน (ถ้ามี)',
	'admin:dcache:setstatus' => 'ตั้งสถานะ',
	'admin:dcache:extension:tests' => 'ทดสอบ',
	'admin:dcache:errorconnection' => 'ไม่สามารถยืนยันการเชื่อมต่อโดยใช้รายละเอียดที่ให้ไว้!',
	'admin:dcache:required:field' =>  'กรุณากรอกข้อมูลในช่องที่จำเป็น',
	'admin:dcache:memcached:authnotsupport' => 'ส่วนขยาย Memcached php ของคุณไม่รองรับการยืนยันตัวตน!',
	
    /*
     * List of ISO 639-1 language codes
     * http://en.wikipedia.org/wiki/List_of_ISO_639-1_codes
     */
    "aa" => "อาฟาร์", "ab" => "อับคาซ", "af" => "อาฟรีกานส์", "am" => "อัมฮารา", "ar" => "อาหรับ", "as" => "อัสสัม", "ay" => "ไอย์มารา", "az" => "อาเซอร์ไบจาน", "ba" => "บัชกีร์", "be" => "เบลารุส", "bg" => "บัลแกเรีย", "bh" => "บิหารี", "bi" => "บิสลามา", "bn" => "เบงกาลี", "bo" => "ทิเบต", "br" => "เบรตัน", "bs" => "บอสเนีย", "ca" => "กาตาลัน", "co" => "คอร์ซิกา", "cs" => "เช็ก", "cy" => "เวลส์", "da" => "เดนมาร์ก", "de" => "เยอรมัน", "dz" => "ซองคา (ภูฏาน)", "el" => "กรีก", "en" => "อังกฤษ", "eo" => "เอสเปรันโต", "es" => "สเปน", "et" => "เอสโตเนีย", "eu" => "บาสก์", "fa" => "เปอร์เซีย", "fi" => "ฟินแลนด์", "fj" => "ฟิจิ", "fo" => "แฟโร", "fr" => "ฝรั่งเศส", "fy" => "ฟริเซียน", "ga" => "ไอริช", "gd" => "สกอตส์เกลิค", "gl" => "กาลิเซีย", "gn" => "กวารานี", "gu" => "คุชราต", "he" => "ฮีบรู", "ha" => "เฮาซา", "hi" => "ฮินดี", "hr" => "โครเอเชีย", "hu" => "ฮังการี", "hy" => "อาร์เมเนีย", "ia" => "อินเตอร์ลิงกัว", "id" => "อินโดนีเซีย", "ie" => "อินเตอร์ลิงกิว", "ik" => "อินูเปียก", "is" => "ไอซ์แลนด์", "it" => "อิตาลี", "iu" => "อินุกติตุต", "iw" => "ฮีบรู (เลิกใช้)", "ja" => "ญี่ปุ่น", "ji" => "ยิดดิช (เลิกใช้)", "jw" => "ชวา", "ka" => "จอร์เจีย", "kk" => "คาซัค", "kl" => "กรีนแลนด์", "km" => "เขมร", "kn" => "กรรณาดะ", "ko" => "เกาหลี", "ks" => "แคชเมียร์", "ku" => "เคิร์ด", "ky" => "คีร์กีซ", "la" => "ละติน", "ln" => "ลิงกาลา", "lo" => "ลาว", "lt" => "ลิทัวเนีย", "lv" => "ลัตเวีย", "mg" => "มาลากาซี", "mi" => "เมารี", "mk" => "มาซิโดเนีย", "ml" => "มาเลยาลัม", "mn" => "มองโกเลีย", "mo" => "มอลโดวา", "mr" => "มราฐี", "ms" => "มลายู", "mt" => "มอลตา", "my" => "พม่า", "na" => "นาอูรู", "ne" => "เนปาล", "nl" => "ดัตช์", "no" => "นอร์เวย์", "oc" => "ออกซิตัน", "om" => "โอโรโม", "or" => "โอริยา", "pa" => "ปัญจาบ", "pl" => "โปแลนด์", "ps" => "ปาทาน", "pt" => "โปรตุเกส", "qu" => "เควชัว", "rm" => "โรแมนซ์", "rn" => "รุนดี", "ro" => "โรมาเนีย", "ru" => "รัสเซีย", "rw" => "คินยารวันดา", "sa" => "สันสกฤต", "sd" => "สินธี", "sg" => "ซังโก", "sh" => "เซอร์โบ-โครเอเชีย", "si" => "สิงหล", "sk" => "สโลวัก", "sl" => "สโลวีเนีย", "sm" => "ซามัว", "sn" => "โชนา", "so" => "โซมาลี", "sq" => "แอลเบเนีย", "sr" => "เซอร์เบีย", "ss" => "สวาตี", "st" => "เซโซโท", "su" => "ซุนดา", "sv" => "สวีเดน", "sw" => "สวาฮีลี", "ta" => "ทมิฬ", "te" => "เตลูกู", "tg" => "ทาจิก", "th" => "ภาษาไทย", "ti" => "ทีกรินยา", "tk" => "เติร์กเมน", "tl" => "ตากาล็อก", "tn" => "สวานา", "to" => "ตองกา", "tr" => "ตุรกี", "ts" => "ซองกา", "tt" => "ตาตาร์", "tw" => "ทวี", "ug" => "อุยกูร์", "uk" => "ยูเครน", "ur" => "อูรดู", "uz" => "อุซเบก", "vi" => "เวียดนาม", "vo" => "โวลาพึค", "wo" => "โวลอฟ", "xh" => "โคซา", "yi" => "ยิดดิช", "yo" => "โยรูบา", "za" => "จ้วง", "zh" => "จีน", "zu" => "ซูลู"
);
ossn_register_languages('th', $th);