<?php
// Q1 tic-tac問題
echo "1から100までのカウントを開始します\n\n";

for ($i = 1; $i <= 100; $i++) {

    if ($i % 4 == 0 && $i % 5 == 0) {
        echo "tic-tac\n";
        
    } else {
        if ($i % 4 == 0) {
            echo "tic\n";
            
        } else {
            if ($i % 5 == 0) {
                echo "tac\n";
                
            } else {
                echo $i . "\n";
            }
        }
    }
}

// Q2 多次元連想配列
// 問題1
echo $personalInfos[1]['name'] . "の番号は" . $personalInfos[1]['tel'] . "です。";

// 問題2
foreach ($personalInfos as $index => $person) {
    echo ($index + 1) . "番目の"
     . $person['name'] . "のメールアドレスは"
     . $person['mail'] . "で、電話番号は"
     . $person['tel'] . "です。" . "\n";
    
}

//問題3
$ageList = [25, 30, 18];

foreach ($personalInfos as $index => $person) {
    $personalInfos[$index]['age'] = $ageList[$index];
}

var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName . 'は' . 
        $subject . 'の授業に参加しました。学籍番号：' . 
        $this->studentId;
    }
}

$student = new Student(120, "西村");

echo '学籍番号' . $student->studentId . '番の生徒は' . $student->studentName . 'です。';


// Q4 オブジェクト-2
public function attend($subject)
    {
        echo $this->studentName . 'は' . 
        $subject . 'の授業に参加しました。学籍番号：' . 
        $this->studentId;
    }

// Q5 定義済みクラス
//問題1
$date = new DateTime();
$date->modify('-1 month');

echo $date->format('Y-m-d');

//問題2
$today = new DateTime();
$past = new DateTime('1992-04-25');
$interval = $today->diff($past);

echo 'あの日から' . $interval->days . '日経過しました。';

?>