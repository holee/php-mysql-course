<?php
$rawKhmer = "  ចាន់    សុខា ";
$rawLatin = "  cHAN   sokHA  ";
$number = 27;

// ដកចន្លោះសងខាង រួចបង្រួមចន្លោះច្រើនឱ្យនៅតែមួយ
$khmer = preg_replace('/\s+/u', ' ', trim($rawKhmer));
$latin = preg_replace('/\s+/', ' ', trim($rawLatin));
$latin = ucwords(strtolower($latin));

$studentId = sprintf('IT-%d-%04d', 2026, $number);
$email = str_replace(' ', '.', strtolower($latin)) . '@example.edu.kh';

echo "ឈ្មោះខ្មែរ៖ [$khmer] ", mb_strlen($khmer), " តួ\n";
echo "ឈ្មោះឡាតាំង៖ $latin\n";
echo "លេខសម្គាល់៖ $studentId\n";
echo "អ៊ីមែល៖ $email\n";
