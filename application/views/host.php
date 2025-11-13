<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Host Page</title>
    <?php $this->load->view('partials/header'); ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/feud.css') ?>">
</head>

<body>
    <?php if (!empty($qna)): ?>
        <div class="score goodwidth" id="score"><?= htmlspecialchars($qna[0]['question']) ?></div>
        <div class="answers-container" id="answers-container">
            <?php $count = 1;
            foreach ($qna[0]['answers'] as $answer): ?>
                <div class="answer-container">
                    <div class="empty"></div>
                    <div class="answer" onclick="revealAnswer(<?= $count - 1 ?>, '<?= htmlspecialchars($answer['answer']) ?>')">
                        <?= htmlspecialchars($answer['answer']) ?>
                    </div>
                    <div class="answer-score" id="<?= $answer['score'] ?>" onclick="addToScore(<?= $count - 1 ?>)">
                        <?= htmlspecialchars($answer['score']) ?>
                    </div>
                </div>
                <?php $count++; endforeach; ?>
        </div>

        <div class="teams">
            <div class="team" id="first" onclick="wePlaying('first_team_score', 'first')">
                <?= htmlspecialchars($teams['first_team_name']) ?><br><?= $teams['first_team_score'] ?>
            </div>

            <div class="team" id="second" onclick="wePlaying('second_team_score', 'second')">
                <?= htmlspecialchars($teams['second_team_name']) ?><br><?= $teams['second_team_score'] ?>
            </div>
        </div>
    <?php else: ?>
        <textarea id="question" class="question" readonly>No Question was set yet</textarea>
    <?php endif; ?>
</body>

</html>