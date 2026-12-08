<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://johnacharles.co');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Method not allowed']); exit; }
$name = trim(strip_tags($_POST['name'] ?? ''));
$email = trim($_POST['email'] ?? '');
$phone = trim(strip_tags($_POST['phone'] ?? ''));
$businessType = trim(strip_tags($_POST['business_type'] ?? ''));
$budgetRange = trim(strip_tags($_POST['budget_range'] ?? ''));
$message = trim(strip_tags($_POST['message'] ?? ''));
$botField = trim($_POST['bot-field'] ?? '');
if ($botField !== '') { echo json_encode(['success'=>true]); exit; }
if ($name === '' || $businessType === '' || $budgetRange === '' || $message === '') { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Please complete all required fields.']); exit; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Please enter a valid email address.']); exit; }
$allowedBudgets = ['Under $3,000','$3,000–$7,500','$7,500–$15,000','$15,000+','Not sure yet'];
if (!in_array($budgetRange, $allowedBudgets, true)) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Please select a valid budget range.']); exit; }
$subject = 'New website inquiry from ' . str_replace(["\r","\n"], '', $name);
$body = "Name: $name\nEmail: $email\nPhone: $phone\nBusiness type: $businessType\nBudget range: $budgetRange\n\n$message";
$headers = "From: Website Contact Form <no-reply@johnacharles.co>\r\n" . "Reply-To: " . str_replace(["\r","\n"], '', $email) . "\r\nContent-Type: text/plain; charset=UTF-8\r\n";
if (mail('johnacharles93@gmail.com', $subject, $body, $headers)) { echo json_encode(['success'=>true]); } else { http_response_code(500); echo json_encode(['success'=>false,'message'=>'Unable to send right now. Please try again later.']); }
