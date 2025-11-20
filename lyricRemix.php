<?php
$title = "Haunted";
$artist = "Taylor Swift";
$mood = "restless";

$verseCount = 3;
$repeatChorus = 2;

$typeJuggleExample = "10" + $verseCount;

$nouns = [
    "line", "time", "dark", "mistake", "breath", "eyes", "pain", "smile",
    "word", "nothing", "something", "everything", "you", "he"
];

$verbs = [
    "walk", "know", "thought", "live", "see", "break", "getting", "trust",
    "coming", "holding", "lose", "made", "leave", "figured", "breathe",
    "turn", "stood", "watched", "mean", "said", "try", "take",
    "make", "wishing", "was", "keeps", "go", "finish", "started", "can’t",
    "be", "gone"
];

$adjectives = [
    "fragile", "quiet", "dark", "cold", "terribly", "haunted", "whole",
    "gone", "wrong"
];

$verse1 = [
    "You and I " . $verbs[0] . " a " . $adjectives[0] . " " . $nouns[0] . " I have known it all this " . $nouns[1],
    "But I never " . $verbs[2] . " I'd " . $verbs[3] . " to " . $verbs[5] . " it " . $nouns[3],
    "It's " . $adjectives[2] . " and it's all too " . $adjectives[1] . " and I can't " . $verbs[7] . " anything now",
    "And it's " . $verbs[9] . " over you like it's all a big " . $nouns[3]
];

$prechorus = [
    "Woah, " . $verbs[9] . " my " . $nouns[4],
    "Won't " . $verbs[10] . " you again",
    "Something's made your " . $nouns[5] . " go " . $adjectives[3]
];

$chorus = [
    "Come on, come on, don't leave me like this",
    "I thought I had you figured out something's gone terribly wrong You're all I " . $verbs[0],
    "Come on, come on, don't leave me like this I thought I had you figured out",
    "Can't breathe whenever you're gone can't turn back now, I'm " . $adjectives[5]
];

$verse2 = [
    "Stood there and " . $verbs[16] . " you " . $verbs[0] . " away",
    "From everything we had but I still " . $verbs[18] . " every " . $nouns[8] . " I " . $verbs[19] . " to you",
    "He will " . $verbs[19] . " to take away my " . $nouns[6] . " and he just might " . $verbs[23] . " me " . $nouns[7],
    "But the " . $adjectives[5] . " time, I'm " . $verbs[20] . " he was you instead"
];

$prechorus2 = [
    "Woah, " . $verbs[9] . " my " . $nouns[4],
    "Won't " . $verbs[10] . " you again",
    "Something " . $verbs[24] . " me holding onto " . $nouns[10]
];

$chorus2 = [
    "Come on, come on, don't leave me like this",
    "I thought I had you figured out something's gone terribly wrong You're all I " . $verbs[0],
    "Come on, come on, don't leave me like this I thought I had you figured out",
    "Can't breathe whenever you're gone can't turn back now, I'm " . $adjectives[5]
];

$bridge = [
    "I " . $verbs[26] . ", I " . $verbs[26],
    "I just " . $verbs[26],
    "You're not " . $verbs[28],
    "You can't be " . $verbs[28] . ", no"
];

$outchorus = [
    "Come on, come on, don't leave me like this",
    "I thought I had you figured out something's gone terribly wrong won't finish what you " . $verbs[27],
    "Come on, come on, don't leave me like this I thought I had you figured out",
    "Can't breathe whenever you're gone I can't turn back now, I'm " . $adjectives[5]
];

$outro = [
    "Oh-oh, oh-oh, oh-oh, oh",
    "You and I " . $verbs[0] . " a " . $adjectives[0] . " " . $nouns[0],
    "I have known it all this " . $nouns[1] . " never ever thought I'd " . $verbs[2] . " it " . $nouns[3],
    "Never thought I'd " . $verbs[2] . " it"
];

$mood .= " and dramatic";
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $title; ?> – PHP Lyric Remix</title>
<style>
    body {
        font-family: Arial;
        background: url('speak now.jpg') no-repeat center center fixed;
        background-size: cover;
        padding: 20px;
        color: #FFFF; 
    }
    h1, h2 { 
        margin-bottom: 5px;
        color: #FFFF; 
    }
    .section { margin: 20px 0; padding: 10px; background: rgba(255, 255, 255, 0); border-left: 4px solid #999; }
</style>
</head>

<body>

<h1><?php echo $title; ?></h1>
<h2>by <?php echo $artist; ?></h2>
<p><strong>Mood:</strong> <?php echo $mood; ?></p>

<hr>

<div class="section">
    <h3>Verse 1</h3>
    <?php
    foreach($verse1 as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<div class="section">
    <h3>Pre-Chorus</h3>
    <?php
    foreach($prechorus as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<div class="section">
    <h3>Chorus</h3>
    <?php
    foreach($chorus as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<div class="section">
    <h3>Verse 2</h3>
    <?php
    foreach($verse2 as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<div class="section">
    <h3>Pre-Chorus</h3>
    <?php
    foreach($prechorus2 as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>


<div class="section">
    <h3>Chorus</h3>
    <?php
    foreach($chorus2 as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<div class="section">
    <h3>Bridge</h3>
    <?php
    foreach($bridge as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<div class="section">
    <h3>Chorus</h3>
    <?php
    foreach($outchorus as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<div class="section">
    <h3>Outro</h3>
    <?php
    foreach($outro as $line){
        echo "<p>$line</p>";
    }
    ?>
</div>

<hr>

<h3>Word Arrays Used</h3>
<p><strong>Nouns:</strong> <?php echo implode(", ", $nouns); ?></p>
<p><strong>Verbs:</strong> <?php echo implode(", ", $verbs); ?></p>
<p><strong>Adjectives:</strong> <?php echo implode(", ", $adjectives); ?></p>

</body>
</html>
