<?php
/* সমস্যা ->১ => এমন একটি ফাংশন তৈরি করুন যেটা দিয়ে আমি আমার ইচ্ছামত যে কোন Loop তৈরি করতে পারব সেটা ছোট থেকে বড় কিংবা বড় থেকে ছোট হতে পারে, ইনিশিয়াল ভ্যালু এবং কন্ডিশনাল ভ্যালু   আমরা ইচ্ছামত দিতে পারব */

function increaseOrDecrease($initValue, $conValue) {
    if (!is_numeric($initValue) || !is_numeric($conValue)) {
        echo "Invalid input";
        return;
    }


    if ($initValue < $conValue) {
        for ($i = $initValue; $i <= $conValue; $i++) {
            echo "$i <br>";
        }
    } elseif ($conValue < $initValue) {
        for ($i = $initValue; $i >= $conValue; $i--) {
            echo "$i <br>";
        }
    } else {
        echo "Both values are equal: $initValue <br>";
    }
}
increaseOrDecrease(16,"g");

 echo "<br> <br> <br>";

 /* সমস্যা ->২ => এমন একটি ফাংশন বানান যেখানে কোন একটি সাবজেক্টের মার্ক দিলে সে জিপিএ এবং গ্রেড রিটার্ন করবে */

function subGPA($mark) {
    if (!is_numeric($mark)) {
        echo "Invalid input.";
        return;
    }
    if ($mark < 0 || $mark > 100) {
        echo "মার্ক 0 থেকে 100-এর মধ্যে হতে হবে।";
        return;
    }

    if ($mark >= 80 && $mark <= 100) {
        echo "তুমি GPA 5 পেয়েছো এবং তোমার গ্রেড হলো A+";
    } elseif ($mark >= 70 && $mark < 80) {
        echo "তুমি GPA 4 পেয়েছো এবং তোমার গ্রেড হলো A";
    } elseif ($mark >= 60 && $mark < 70) {
        echo "তুমি GPA 3.5 পেয়েছো এবং তোমার গ্রেড হলো A-";
    } elseif ($mark >= 50 && $mark < 60) {
        echo "তুমি GPA 3 পেয়েছো এবং তোমার গ্রেড হলো B";
    } elseif ($mark >= 40 && $mark < 50) {
        echo "তুমি GPA 2 পেয়েছো এবং তোমার গ্রেড হলো C";
    } elseif ($mark >= 33 && $mark < 40) {
        echo "তুমি GPA 2 পেয়েছো এবং তোমার গ্রেড হলো C";
    } else {
        echo "তুমি GPA 0 পেয়েছো এবং তোমার গ্রেড হলো F";
    }
}
subGPA(36);

 echo "<br> <br> <br>";

 /*সমস্যা-> ৩ => এমন একটি  ফাংশন তৈরি করুন যাকে ছয়টি সাবজেক্ট এর marks দিলে সে প্রতিটি সাবজেক্টের জিপিএ এবং গ্রেড সহ ফাইনাল রেজাল্ট  জিপিএ এবং গ্রেড আকারে রিটার্ন করবেন
 */

function allResult($bangla, $english, $math, $science, $social, $region) {
    $marks = [$bangla, $english, $math, $science, $social, $region];
    
    $subjects = ["Bangla", "English", "Math", "Science", "Social", "Region"];
    
    $results = [];
    
    $totalGPA = 0;
    
    for ($i = 0; $i < count($marks); $i++) {
        $mark = $marks[$i];
        $subject = $subjects[$i];

        if (!is_numeric($mark) || $mark < 0 || $mark > 100) {
            $results[] = "$subject: Invalid mark ($mark)";
            continue;
        }

        if ($mark >= 80) {
            $gpa = 5.00;
            $msg = "GPA 5 এবং গ্রেড A+";
        } elseif ($mark >= 70) {
            $gpa = 4.00;
            $msg = "GPA 4 এবং গ্রেড A";
        } elseif ($mark >= 60) {
            $gpa = 3.50;
            $msg = "GPA 3.5 এবং গ্রেড A-";
        } elseif ($mark >= 50) {
            $gpa = 3.00;
            $msg = "GPA 3 এবং গ্রেড B";
        } elseif ($mark >= 40) {
            $gpa = 2.00;
            $msg = "GPA 2 এবং গ্রেড C";
        } elseif ($mark >= 33) {
            $gpa = 1.00;
            $msg = "GPA 1 এবং গ্রেড D";
        } else {
            $gpa = 0.00;
            $msg = "GPA 0 এবং গ্রেড F";
        }

    
        $results[] = "$subject বিষয়ে: মার্ক = $mark, $msg";


        $totalGPA += $gpa;
    }


    $finalGPA = $totalGPA / count($marks);
    $finalGPA = round($finalGPA, 2);

    if ($finalGPA == 5) {
        $finalGrade = "A+";
    } elseif ($finalGPA >= 4) {
        $finalGrade = "A";
    } elseif ($finalGPA >= 3.5) {
        $finalGrade = "A-";
    } elseif ($finalGPA >= 3) {
        $finalGrade = "B";
    } elseif ($finalGPA >= 2) {
        $finalGrade = "C";
    } elseif ($finalGPA >= 1) {
        $finalGrade = "D";
    } else {
        $finalGrade = "F";
    }

    foreach ($results as $result) {
        echo "$result <br>";
    }

    echo "<strong>ফাইনাল ফলাফল: GPA = $finalGPA, গ্রেড = $finalGrade</strong><br>";
}

allResult(85, 75, 90, 65, 80, 70);

 echo "<br> <br> <br>";

 /* সমস্যা-> ৪ => আয়তক্ষেত্র, বর্গক্ষেত্র, বৃত্ত এবং ত্রিভুজের ক্ষেত্রফল বের করার জন্য একটি ফাংশন বানান  */

 function Area($shape, ...$values) {
    $shape = strtolower($shape);

    switch ($shape) {
        case 'rectangle':
            if (count($values) != 2) {
                return "Length and width are required for rectangle.";
            }
            $length = $values[0];
            $width = $values[1];
            if (!is_numeric($length) || !is_numeric($width) || $length <= 0 || $width <= 0) {
                return "Length and width must be positive numbers.";
            }
            $area = $length * $width;
            return "আয়তক্ষেত্রের ক্ষেত্রফল: $area বর্গ একক";

        case 'square':
            if (count($values) != 1) {
                return "A square only requires the length of one side.";
            }
            $side = $values[0];
            if (!is_numeric($side) || $side <= 0) {
                return "The length of the arm must be a positive number.";
            }
            $area = $side * $side;
            return "বর্গক্ষেত্রের ক্ষেত্রফল: $area বর্গ একক";

        case 'circle':
            if (count($values) != 1) {
                return "Only the radius is required for the circle.";
            }
            $radius = $values[0];
            if (!is_numeric($radius) || $radius <= 0) {
                return "Radius must be a positive number.";
            }
            $area = pi() * $radius * $radius;
            $area = round($area, 2); 
            return "বৃত্তের ক্ষেত্রফল: $area বর্গ একক";

        case 'triangle':
            if (count($values) != 2) {
                return "Triangle requires base and height.";
            }
            $base = $values[0];
            $height = $values[1];
            if (!is_numeric($base) || !is_numeric($height) || $base <= 0 || $height <= 0) {
                return "Area and height must be positive numbers.";
            }
            $area = 0.5 * $base * $height;
            return "ত্রিভুজের ক্ষেত্রফল: $area বর্গ একক";

        default:
            return "Shape '$shape' is not supported. Supported shapes: rectangle, square, circle, triangle";
    }
}
 echo area("rectangle", 10, 5);

  echo "<br> <br> <br>";

 /* সমস্যা-> ৫ => BMI ( Body Mass Index ) বের করার জন্য একটি ফাংশন বানান যে কিনা BMI এর রেজাল্ট অনুযায়ী দিকনির্দেশনা রিটার্ন করবে  */

 function calculateBMI($weight, $height) {
    if (!is_numeric($weight) || !is_numeric($height)) {
        return "Weight and height must be numbers.";
    }

    if ($weight <= 0) {
        return "Weight must be positive.";
    }

    if ($height <= 0) {
        return "Height must be positive.";
    }

    $bmi = $weight / ($height * $height);
    $bmi = round($bmi, 2);

    if ($bmi < 18.5) {
        $result = "আপনার BMI: $bmi (ওজন কম)";
        $advice = "আপনার ওজন কম। খাওয়ার পরিমাণ বাড়াতে হবে";
    } elseif ($bmi >= 18.5 && $bmi < 24.9) {
        $result = "আপনার BMI: $bmi (স্বাভাবিক ওজন)";
        $advice = "আপনার ওজন স্বাভাবিক। এভাবেই থাকেন।";
    } elseif ($bmi >= 25 && $bmi < 29.9) {
        $result = "আপনার BMI: $bmi (ওজন বেশি)";
        $advice = "আপনার ওজন সামান্য বেশি। ";
    } else {
        $result = "আপনার BMI: $bmi (অতিরিক্ত)";
        $advice = "আপনার ওজন অতিরিক্ত।";
    }
    return "$result<br>পরামর্শ: $advice";
}
echo calculateBMI(70, 1.75);
echo "<br> <br> <br>";

 /* সমস্যা-> ৬ => এমন একটি ফাংশন বানান যে কিনা  যেকোনো অ্যামাউন্ট এর কারেন্সি কে বাংলাদেশী টাকায় রিটার্ন করবে,  কারেন্সি হিসেবে ডলার পাউন্ড ইউরো রিয়াল ব্যবহার করতে পারেন */

 function convertToBDT($amount, $currency) {
    $currency = strtoupper($currency);

    $rates = [
        'USD' => 120,   
        'GBP' => 155,   
        'EUR' => 132,   
        'SAR' => 32,
    ];

    if (!is_numeric($amount) || $amount < 0) {
        return "Must be positive";
    }

    if (!array_key_exists($currency, $rates)) {
        return "'$currency' can't accepted। Please give currency: USD, GBP, EUR, SAR";
    }

    $bdt = $amount * $rates[$currency];
    $bdt = number_format($bdt, 2);

    return "$amount $currency = $bdt ৳ (BDT)";
}
echo convertToBDT(10, 'USD');
echo "<br> <br> <br>";

 /* সমস্যা-> ৭ => এমন একটি ফাংশন তৈরি করুন যে ফাংশনটির ব্যবহার করেন মাধ্যমে ব্যবহারকারী হেডলাইন প্যারাগ্রাফ এবং বাটন তৈরি করতে পারবে পাশাপাশি প্রয়োজনীয় সকল ডিজাইন ব্যবহার করতে পারবেন যেমন ফ্রন্ট ফ্যামিলি, ফ্রন্ট সাইজ, ফ্রন্ট কালার , ফন্ট এলাইনমেন্ট ব্যাকগ্রাউন্ড কালার সহ মোটামুটি সকল কিছু ব্যবহার করতে পারবেন
*/


 /* সমস্যা-> ৮ => এমন একটি ফাংশন তৈরি করুন যাকে ইমেজ এর লিংক দিলে সে ওই ইমেজটাকে width, height, border-radious সহ বিভিন্নভাবে রিটার্ন করবে
*/

function createImage($src, $height, $width, $radius, $radiusUnit) {

 
    $html = "<img src=\"$src\" style=\"height: $height px; width: $width px; border-radius: $radius$radiusUnit;\">";

    return $html;
}
echo createImage("https://images.squarespace-cdn.com/content/v1/607f89e638219e13eee71b1e/1684821560422-SD5V37BAG28BURTLIXUQ/michael-sum-LEpfefQf4rU-unsplash.jpg, 100,100,2");