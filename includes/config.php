<?php
/* ------------------------------------------------------------------
   Business details. Edit this file and every page updates.
------------------------------------------------------------------- */
const SITE = [
    'name'      => 'Joy Lifts',
    'tagline'   => 'Elevating your world',
    'phone'     => '098853 74777',
    'phone_tel' => '+919885374777',

    // Leave empty to hide. Enquiries are emailed here once it is filled in.
    'email'     => '',
    // Digits only with country code, e.g. 919885374777. Leave empty to hide the WhatsApp button.
    'whatsapp'  => '919885374777',

    'address'   => ['Flat No. 156, Block No. C5', '100 Feet Road, 4th Line, Enikepadu', 'Vijayawada, Kanuru', 'Andhra Pradesh 520007'],
    'lat'       => 16.5079812,
    'lng'       => 80.7032989,
    'hours'     => ['Monday to Saturday' => '9 AM – 8 PM', 'Sunday' => 'Closed'],

    'google'    => 'https://www.google.com/maps/place/Joy+Lifts/data=!4m2!3m1!1s0x3a35fb77fea58eb1:0x544f962f13e0948d',
    'instagram' => 'https://www.instagram.com/joylifts2015/',

    // Shown on the home page. Update when your Google rating changes.
    'rating'       => '5.0',
    'rating_count' => 4,
];

const NAV = [
    'index.php'    => 'Home',
    'about.php'    => 'About',
    'lifts.php'    => 'Lifts',
    'services.php' => 'Services',
    'gallery.php'  => 'Gallery',
    'contact.php'  => 'Contact',
];

date_default_timezone_set('Asia/Kolkata');

/** Escape text for HTML output. */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
