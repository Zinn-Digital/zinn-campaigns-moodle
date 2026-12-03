<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Arabic strings for local_zinncampaigns.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apiurl'] = 'عنوان واجهة البرمجة';
$string['apiurl_desc'] = 'اتركه https://api.zinndigital.com ما لم يطلب منك دعم Zinn تغييره.';
$string['consentfield'] = 'حقل الموافقة في الملف الشخصي';
$string['consentfield_desc'] = 'الاسم المختصر لحقل ملف شخصي من نوع مربع اختيار (مثل marketingconsent). يُرسَل المربع المحدد كموافقة تسويقية. اتركه فارغًا لإرسال كل جهة اتصال دون موافقة تسويقية.';
$string['consenttext'] = 'نص الموافقة';
$string['consenttext_default'] = 'نعم، أرسلوا لي الأخبار وتحديثات الدورات بالبريد. يمكنني إلغاء الاشتراك في أي وقت.';
$string['consenttext_desc'] = 'الكلمات نفسها المعروضة بجانب مربع الموافقة. تُحفَظ مع كل جهة اتصال كدليل.';
$string['enabled'] = 'إرسال جهات الاتصال إلى Zinn Campaigns';
$string['enabled_desc'] = 'عند التفعيل، تُرسَل التسجيلات الجديدة والالتحاق بالدورات في الخلفية.';
$string['errorsend'] = 'تعذّر الوصول إلى Zinn Campaigns ({$a})؛ ستُعاد المحاولة تلقائيًا.';
$string['extralabels'] = 'تسميات إضافية';
$string['extralabels_desc'] = 'تسميات تُضاف إلى كل جهة اتصال، واحدة في كل سطر أو مفصولة بفواصل. تحصل كل جهة اتصال أيضًا على "Moodle: signup" أو "Moodle: <اسم الدورة>".';
$string['intro'] = 'يرسل كل مستخدم جديد وكل التحاق بدورة إلى حسابك في Zinn Campaigns مع تسمية باسم الدورة. أنشئ مفتاح الموقع من لوحة Zinn: الحملات > ربط موقع.';
$string['pluginname'] = 'Zinn Campaigns';
$string['privacy:metadata:zinncampaigns'] = 'تُرسَل بيانات الاتصال إلى Zinn Campaigns، خدمة التسويق بالبريد في حساب Zinn Digital الخاص بمالك الموقع.';
$string['privacy:metadata:zinncampaigns:consent'] = 'ما إذا وافق المستخدم على تلقي رسائل تسويقية، والنص الذي رآه.';
$string['privacy:metadata:zinncampaigns:course'] = 'اسم الدورة التي التحق بها المستخدم، يُرسَل كتسمية.';
$string['privacy:metadata:zinncampaigns:email'] = 'عنوان البريد الإلكتروني للمستخدم.';
$string['privacy:metadata:zinncampaigns:firstname'] = 'الاسم الأول للمستخدم.';
$string['privacy:metadata:zinncampaigns:lastname'] = 'اسم العائلة للمستخدم.';
$string['sendenrol'] = 'إرسال الالتحاق بالدورات';
$string['sendenrol_desc'] = 'إرسال جهة اتصال بتسمية "Moodle: <اسم الدورة>" عند تسجيل مستخدم في دورة.';
$string['sendsignup'] = 'إرسال التسجيلات الجديدة';
$string['sendsignup_desc'] = 'إرسال جهة اتصال بتسمية "Moodle: signup" عند إنشاء حساب مستخدم.';
$string['sitekey'] = 'مفتاح الموقع';
$string['sitekey_desc'] = 'المفتاح السري (zcs_...) من الحملات > ربط موقع في لوحة Zinn.';
$string['tasksendlead'] = 'إرسال جهة اتصال إلى Zinn Campaigns';
