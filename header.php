<header>
    <a href="index.php"><img alt="Un gif de chat avec un papillon" src="assets/images/gif1.gif"/></a>
    <p>
        Zacharie Cicorella-Revol — <?php
        $dateNaissance = '2007-10-11';

        $naissance = new DateTime($dateNaissance);
        $aujourdhui = new DateTime('today');
        $age = $naissance->diff($aujourdhui)->y;

        echo $age;
        ?> ans<br>Étudiant en informatique (BUT-2 Lyon)
    </p>
</header>