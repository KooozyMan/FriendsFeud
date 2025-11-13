<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>سوال وجواب</title>
    <?php $this->load->view('partials/header'); ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/feud.css') ?>">
</head>

<body>
    <div class="score" id="score"><?= htmlspecialchars(0) ?></div> <!-- $qna[0]['question'] -->
    <div class="answers-container" id="answers-container">
        <?php $count = 1;
        foreach ($qna[0]['answers'] as $answer): ?>
            <div class="answer-container">
                <div class="empty"></div>
                <div class="answer" onclick="revealAnswer(<?= $count - 1 ?>, '<?= htmlspecialchars($answer['answer']) ?>')">
                    <?= htmlspecialchars($count) ?>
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

    <form method="get" action="<?= base_url('Main/addScore') ?>">
        <button type="submit">Submit</button>
        <input type="hidden" name="score" id="score_input">
        <input type="hidden" name="winning_team" id="winning_input">
    </form>

    <div class="hidden-in-plain-sight" onclick="ehhh()"></div>
    <div class="ehhh ehhh-hide" id="ehhh">
        <div class="inside-ehhh" id="inside-ehhh">
            <img class="smol" id="smol" src="<?= base_url('/assets/img/ehhh.png') ?>" style="opacity: 0;">
        </div>
    </div>
</body>

<script>
    var counter = 1;

    function revealAnswer(index, text) {
        const answerBox = document.querySelectorAll('.answer')[index];
        answerBox.style.transition = 'transform 0.6s';
        answerBox.style.transform = 'rotateY(90deg)';
        setTimeout(() => {
            answerBox.textContent = text;
            answerBox.style.transform = 'rotateY(0deg)';
            answerBox.classList.add('pads');
        }, 600);
    }

    function addToScore(index) {
        const scoreBox = document.querySelectorAll('.answer-score')[index];
        const finalScore = document.getElementById('score_input');
        var amountToAdd = parseInt(scoreBox.id) + parseInt(document.getElementById('score').textContent);
        document.getElementById('score').textContent = amountToAdd;
        scoreBox.id = 0;
        finalScore.value = amountToAdd;
    }

    function wePlaying(team, myId) {
        const teamBox = document.getElementById(myId);
        const oppsTeamBox = document.getElementById(myId == 'first' ? 'second' : 'first');
        const teamWinner = document.getElementById('winning_input');
        teamBox.classList.add('animate');
        oppsTeamBox.classList.remove('animate');
        teamWinner.value = team;
    }

    function ehhh() {
        const outer = document.getElementById('ehhh');
        const start = document.getElementById('inside-ehhh');
        const toClone = document.getElementById('smol');

        outer.classList.remove('ehhh-hide');
        outer.classList.add('ehhh-show');
        if (counter == 2) {
            outer.classList.add('ehhh2');
        } else if (counter == 3) {
            outer.classList.remove('ehhh2');
            outer.classList.add('ehhh3');
        } else {
            outer.classList.remove('ehhh3');
        }

        for (let i = 0; i < counter; i++) {
            const cloned = toClone.cloneNode(true);
            cloned.removeAttribute('id');
            cloned.style.opacity = '1';
            start.appendChild(cloned);
            setTimeout(() => { cloned.remove(); }, 1500);
        }

        setTimeout(() => {
            outer.classList.add('ehhh-hide');
            outer.classList.remove('ehhh-show');
        }, 1550);

        if (counter == 3) {
            counter = 1;
        } else {
            counter++;
        }
    }
</script>

</html>