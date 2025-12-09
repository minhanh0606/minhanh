<?php
header('Content-Type: application/json; charset=utf-8');

// input
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$content = isset($_POST['content']) ? trim($_POST['content']) : '';
$model = isset($_POST['model']) ? $_POST['model'] : 'keyword';
$text = mb_strtolower($title . ' ' . $content, 'UTF-8');

// labels & keywords
$keywords = [
  'Thế giới' => ['quốc tế','ngoại giao','thế giới','chiến','chiến tranh','bầu cử'],
  'Kinh doanh' => ['kinh doanh','doanh nghiệp','cổ phiếu','thị trường','giá','đầu tư','IPO','giá cổ'],
  'Thể thao' => ['bóng đá','bóng rổ','trận','cầu thủ','giải','ghi bàn','hòa','thắng','thua'],
  'Khoa học-Công nghệ' => ['công nghệ','ai','trí tuệ nhân tạo','chip','phần mềm','robot','nghiên cứu']
];

// base scoring: count keywords
$scores = array_fill_keys(array_keys($keywords), 0);
foreach ($keywords as $label => $words) {
    foreach ($words as $w) {
        $c = mb_substr_count($text, mb_strtolower($w,'UTF-8'));
        if ($c>0) $scores[$label] += $c * 3;
    }
}

// fallback heuristics
if (array_sum($scores) == 0) {
    if (preg_match('/(giá|vnđ|đầu tư|cổ)/ui', $text)) $scores['Kinh doanh'] += 3;
    if (preg_match('/(trận|bóng|cầu thủ)/ui', $text)) $scores['Thể thao'] += 3;
    if (preg_match('/(ngoại|quốc tế|bầu cử)/ui', $text)) $scores['Thế giới'] += 2;
    if (preg_match('/(công nghệ|AI|robot)/ui', $text)) $scores['Khoa học-Công nghệ'] += 2;
}

// small randomization to simulate model behavior
foreach ($scores as $k => $v) {
    $noise = rand(0,2);
    $scores[$k] = $v + $noise;
}

// model-specific adjustment to simulate differences
switch($model){
    case 'nb': // Naive Bayes: tends to amplify high-frequency features
        foreach ($scores as $k=>$v) $scores[$k] = $v * 1.2 + rand(0,1);
        break;
    case 'lr': // Logistic Regression: smoother, balanced
        foreach ($scores as $k=>$v) $scores[$k] = $v * 1.0 + rand(0,2);
        break;
    case 'svm': // SVM: tends to be confident on clear signals
        foreach ($scores as $k=>$v) $scores[$k] = $v * 1.3;
        // add slight bias towards 'Thể thao' if sports words present
        if (mb_strpos($text,'bóng')!==false) $scores['Thể thao'] += 4;
        break;
    default:
        // keyword default already set
        break;
}

// smoothing
foreach ($scores as $k => $v) $scores[$k] = $v + 1;

// normalize to percentages
$sum = array_sum($scores);
$classes = [];
foreach ($scores as $label => $val) {
    $pct = $sum>0 ? round(($val/$sum)*100) : 0;
    $classes[] = ['name'=>$label, 'confidence'=>$pct];
}

// ensure sum 100 by adjusting last
$sumPct = array_sum(array_column($classes,'confidence'));
if ($sumPct !== 100) {
    $diff = 100 - $sumPct;
    $classes[count($classes)-1]['confidence'] += $diff;
}

// prediction: class with highest confidence
$pred = '';
$best = -1;
foreach ($classes as $c) {
    if ($c['confidence'] > $best) { $best = $c['confidence']; $pred = $c['name']; }
}

echo json_encode(['classes'=>$classes,'prediction'=>$pred], JSON_UNESCAPED_UNICODE);
?>
