<?php
// Q1 変数と文字列
$name = "西村";
echo "私の名前は「" . $name . "」です。";

// Q2 四則演算
$num = 5 * 4;
echo $num . "\n";

$num2  = $num / 2;
echo $num2;

// Q3 日付操作
$now = date("Y年m月d日 H時i分s秒");
echo "現在時刻は" . $now . "です。";

// Q4 条件分岐-1 if文
$device = 'mac';

if ($device == 'windows') {
    echo '使用OSは、windoesです。';
} else {
    if ($device == 'mac'){
        echo '使用OSは、macです。';
    } else {
        echo 'どちらでもありません。';
    }
}

// Q5 条件分岐-2 三項演算子
$age = 26;
echo ($age < 18) ? '未成年です。' : '成人です。';

// Q6 配列
$kanto = ['茨城県','群馬県','栃木県','千葉県','埼玉県','東京都','神奈川県'];
echo $kanto[2] . "と". $kanto[3] . "は関東地方の都道府県です。";


// Q7 連想配列-1
$kanto = [
    "東京都" => "新宿区",
    "神奈川県" => "横浜市",
    "千葉県" => "千葉市",
    "埼玉県" => "さいたま市",
    "栃木県" => "宇都宮市",
    "群馬県" => "前橋市",
    "茨城県" => "水戸市"
];

foreach ($kanto as $capital) {
    echo $capital . "\n";
}

// Q8 連想配列-2
foreach ($kanto as $pref => $capital) {
  if ($pref == "埼玉県") {
    echo $pref . "の県庁所在地は、" . $capital . "です。";
  }
}

// Q9 連想配列-3
$kanto["愛知県"] = "名古屋市";
$kanto["大阪府"] = "大阪市";

$kantotiho = ["東京都", "神奈川県", "千葉県", "埼玉県", "栃木県", "群馬県", "茨城県"];

foreach ($kanto as $pref => $capital) {
    
    if (in_array($pref, $kantotiho)) {
      echo $pref . "の県庁所在地は、" . $capital . "です。" . "\n";
    } else {
      echo $pref . "は関東地方ではありません。" . "\n";
    }
}

// Q10 関数-1
function hello($name = "金谷")
{
    echo $name . "さん、こんにちは。" . "\n";
    
}

hello();
hello('安藤');

// Q11 関数-2
function calcTaxInPrice($price) 
{
    return $price * 1.1;
}

$price = 1000;

$taxInPrice = calcTaxInPrice($price);

echo $price . "円の商品の税込価格は" . $taxInPrice . "円です。";

// Q12 関数とif文
function distinguishNum($num)
{
    if ($num % 2 == 1) {
        return $num . "は奇数です。";
    } else {
        return $num . "は偶数です。";
    }
}

echo distinguishNum(11) . "\n";
echo distinguishNum(24) . "\n";

// Q13 関数とswitch文
function evaluateGrade($grade) {
    switch ($grade){
        case "A":
        case "B":
            return "合格です。";
            
        case "C":
            return "合格ですが追加課題があります。";
            
        case "D": "不合格です。";
        
        default:
            return "判定不明です。講師に問い合わせてください。";
    }
}

echo evaluateGrade("A") . "\n";
echo evaluateGrade("E") . "\n";

?>