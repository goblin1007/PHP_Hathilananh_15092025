<?php
//Câu 8: Function giải phương trình bậc 2
function giaiPTBac2($a, $b, $c) {
    if ($a == 0) {
        if ($b == 0) {
            return $c == 0 ? "Vô số nghiệm" : "Vô nghiệm";
        } else {
            return "Nghiệm: x = " . (-$c / $b);
        }
    }
    $delta = $b*$b - 4*$a*$c;
    if ($delta < 0) return "Vô nghiệm";
    if ($delta == 0) return "Nghiệm kép: x = " . (-$b / (2*$a));
    $x1 = (-$b + sqrt($delta)) / (2*$a);
    $x2 = (-$b - sqrt($delta)) / (2*$a);
    return "Nghiệm: x1 = $x1, x2 = $x2";

    // Thêm echo hiển thị kết quả Câu 8
    echo "Câu 8: " . giaiPTBac2(1, -3, 2) . "\n"; // ví dụ phương trình x^2 - 3x + 2 = 0
    //ketqua Câu 8: Nghiệm: x1 = 2, x2 = 1
}

//Câu 9: Function in ra màn hình chữ nhật rỗng 5x7
function inHinhChuNhatRong($rows, $cols) {
    for ($i = 1; $i <= $rows; $i++) {
        for ($j = 1; $j <= $cols; $j++) {
            if ($i == 1 || $i == $rows || $j == 1 || $j == $cols) {
                echo "*";
            } else {
                echo " ";
            }
        }
        echo "\n";
    }
}

inHinhChuNhatRong(5, 7);

//Câu 10: Function tính trung bình cộng của mảng

function average($arr) {
    if (count($arr) == 0) return 0;
    return array_sum($arr) / count($arr);
}

echo average([1,2,3,4,5]); // 3


?>
