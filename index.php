<?php
// Assignment Week 06: ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม

$courses = [
    'Web Development' => 500,
    'Data Analytics' => 700,
    'Artificial Intelligence' => 900,
    'Cybersecurity' => 800
];

$values = [
    'applicant_id' => '',
    'fullname' => '',
    'email' => '',
    'course' => '',
    'days' => ''
];

$errors = [];
$isValid = false;
$total = 0;

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($values as $key => $value) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $values[$key] = trim($_POST[$key]);
        }
    }

    // ตรวจสอบรหัสผู้สมัคร
    if ($values['applicant_id'] === '') {
        $errors['applicant_id'] = 'กรุณากรอกรหัสผู้สมัคร';
    } elseif (!preg_match('/^TR[0-9]{3}$/', $values['applicant_id'])) {
        $errors['applicant_id'] = 'รหัสต้องขึ้นต้นด้วย TR ตามด้วยตัวเลข 3 หลัก';
    }

    // ตรวจสอบชื่อ
    if ($values['fullname'] === '') {
        $errors['fullname'] = 'กรุณากรอกชื่อ-นามสกุล';
    } elseif (preg_match('/^.{101,}$/us', $values['fullname'])) {
        $errors['fullname'] = 'ชื่อต้องมีความยาวไม่เกิน 100 ตัวอักษร';
    }

    // ตรวจสอบอีเมล
    if ($values['email'] === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }

    // ตรวจสอบหลักสูตร
    if (!array_key_exists($values['course'], $courses)) {
        $errors['course'] = 'กรุณาเลือกหลักสูตรที่ถูกต้อง';
    }

    // ตรวจสอบจำนวนวัน
    if ($values['days'] === '') {
        $errors['days'] = 'กรุณากรอกจำนวนวัน';
    } elseif (!preg_match('/^[0-9]+$/', $values['days']) ||
              (int)$values['days'] < 1 ||
              (int)$values['days'] > 3) {
        $errors['days'] = 'จำนวนวันต้องเป็นจำนวนเต็มตั้งแต่ 1 ถึง 3 วัน';
    }

    // คำนวณเมื่อข้อมูลถูกต้องทั้งหมด
    if (empty($errors)) {
        $total = $courses[$values['course']] * (int)$values['days'];
        $isValid = true;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Registration</title>

    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Kanit', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #e0e7ff, #f3e8ff, #dbeafe);
            padding: 40px 15px;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header .icon {
            width: 75px;
            height: 75px;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            color: white;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 15px;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.25);
        }

        .header h1 {
            font-size: 30px;
            font-weight: 600;
            color: #312e81;
        }

        .header p {
            color: #64748b;
            font-size: 15px;
            margin-top: 5px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(51, 65, 85, 0.10);
        }

        .card-title {
            font-size: 21px;
            font-weight: 500;
            margin-bottom: 5px;
            color: #312e81;
        }

        .card-subtitle {
            font-size: 14px;
            color: #94a3b8;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #334155;
        }

        .required {
            color: #ef4444;
        }

        input, select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            font-family: inherit;
            font-size: 15px;
            outline: none;
            background: #f8fafc;
            color: #1e293b;
            transition: 0.2s;
        }

        input:focus, select:focus {
            border-color: #6366f1;
            background: white;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }

        input.invalid, select.invalid {
            border-color: #ef4444;
            background: #fff7f7;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .submit-btn {
            width: 100%;
            border: none;
            padding: 14px;
            margin-top: 8px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            color: white;
            font-family: inherit;
            font-size: 17px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.25);
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            padding: 15px 18px;
            border-radius: 12px;
            margin-bottom: 22px;
            color: #b91c1c;
        }

        .error-box h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .error-box ul {
            padding-left: 20px;
            font-size: 14px;
        }

        .success-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 22px;
        }

        .success-box h3 {
            color: #15803d;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 9px 0;
            border-bottom: 1px solid #dcfce7;
            font-size: 14px;
        }

        .result-row:last-child {
            border-bottom: none;
        }

        .total {
            margin-top: 15px;
            padding: 15px;
            border-radius: 10px;
            background: #dcfce7;
            color: #166534;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 18px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            margin-top: 22px;
        }

        @media (max-width: 500px) {
            .card {
                padding: 23px 18px;
            }

            .header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="icon">📚</div>
        <h1>Training Registration</h1>
        <p>ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม</p>
    </div>

    <div class="card">

        <h2 class="card-title">ลงทะเบียนเข้าร่วมอบรม</h2>
        <p class="card-subtitle">กรุณากรอกข้อมูลให้ครบถ้วน</p>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <h3>⚠️ กรุณาตรวจสอบข้อมูลอีกครั้ง</h3>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($isValid): ?>
            <div class="success-box">
                <h3>✓ ลงทะเบียนสำเร็จ!</h3>

                <div class="result-row">
                    <span>รหัสผู้สมัคร</span>
                    <strong><?= e($values['applicant_id']) ?></strong>
                </div>

                <div class="result-row">
                    <span>ชื่อ-นามสกุล</span>
                    <strong><?= e($values['fullname']) ?></strong>
                </div>

                <div class="result-row">
                    <span>อีเมล</span>
                    <strong><?= e($values['email']) ?></strong>
                </div>

                <div class="result-row">
                    <span>หลักสูตร</span>
                    <strong><?= e($values['course']) ?></strong>
                </div>

                <div class="result-row">
                    <span>จำนวนวัน</span>
                    <strong><?= e($values['days']) ?> วัน</strong>
                </div>

                <div class="total">
                    <span>ค่าใช้จ่ายทั้งหมด</span>
                    <span><?= number_format($total) ?> บาท</span>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="" novalidate>

            <div class="form-group">
                <label>รหัสผู้สมัคร <span class="required">*</span></label>
                <input
                    type="text"
                    name="applicant_id"
                    placeholder="เช่น TR001"
                    value="<?= e($values['applicant_id']) ?>"
                    class="<?= isset($errors['applicant_id']) ? 'invalid' : '' ?>"
                >
                <?php if (isset($errors['applicant_id'])): ?>
                    <p class="error-text"><?= e($errors['applicant_id']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>ชื่อ-นามสกุล <span class="required">*</span></label>
                <input
                    type="text"
                    name="fullname"
                    placeholder="กรอกชื่อและนามสกุล"
                    value="<?= e($values['fullname']) ?>"
                    class="<?= isset($errors['fullname']) ? 'invalid' : '' ?>"
                >
                <?php if (isset($errors['fullname'])): ?>
                    <p class="error-text"><?= e($errors['fullname']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>อีเมล <span class="required">*</span></label>
                <input
                    type="email"
                    name="email"
                    placeholder="example@email.com"
                    value="<?= e($values['email']) ?>"
                    class="<?= isset($errors['email']) ? 'invalid' : '' ?>"
                >
                <?php if (isset($errors['email'])): ?>
                    <p class="error-text"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>หลักสูตรที่ต้องการอบรม <span class="required">*</span></label>
                <select
                    name="course"
                    class="<?= isset($errors['course']) ? 'invalid' : '' ?>"
                >
                    <option value="">-- เลือกหลักสูตร --</option>

                    <?php foreach ($courses as $course => $price): ?>
                        <option
                            value="<?= e($course) ?>"
                            <?= $values['course'] === $course ? 'selected' : '' ?>
                        >
                            <?= e($course) ?> (<?= number_format($price) ?> บาท/วัน)
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if (isset($errors['course'])): ?>
                    <p class="error-text"><?= e($errors['course']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>จำนวนวันที่เข้าร่วม <span class="required">*</span></label>
                <input
                    type="number"
                    name="days"
                    placeholder="กรอกจำนวน 1 - 3 วัน"
                    value="<?= e($values['days']) ?>"
                    class="<?= isset($errors['days']) ? 'invalid' : '' ?>"
                >
                <?php if (isset($errors['days'])): ?>
                    <p class="error-text"><?= e($errors['days']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="submit-btn">
                ลงทะเบียนเข้าร่วมอบรม →
            </button>

        </form>
    </div>

    <div class="footer">
        © 2026 Training Registration System
    </div>

</div>

</body>
</html>