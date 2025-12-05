<?php 

class GameGuess {

    private $isExit;
    private $timeStart;
    private $timeEnd;
    private $trackingHighScore = [];

    public function __construct()
    {
        $this->isExit = false;
    }

    public function run()
    {
        $this->showWelcome();
        //start game loop
        while(!$this->isExit){

            list($maxAttempts, $level) = $this->showOptionChoices();
            echo "Let's start the game!\n";
            //start playing
            $this->timeStart = time();
            $this->startGuess($maxAttempts, $level);

            $this->askPlayAgain();
        }
        $this->showTrackingHighScore();
    }
    
    private function showWelcome()
    {
        echo "Welcome to the Number Guessing Game!\n";
        echo "I'm thinking of a number between 1 and 100.\n";
        echo "You have 5 chances to guess the correct number.\n\n";
    }

    private function showOptionChoices()
    {
        echo "Please select the difficulty level:\n";
        echo "1. Easy (10 chances)\n";
        echo "2. Medium (5 chances)\n";
        echo "3. Hard (3 chances)\n";

        $maxAttempts = 0;
        $level = trim(fgets(fopen ("php://stdin","r")));
        echo "Enter your choice: $level\n\n";
        
        switch($level){
            case 1:
                $maxAttempts = 10;
                echo "Great! You have selected the Easy difficulty level.\n";
                break;
            case 2:
                $maxAttempts = 5;
                echo "Great! You have selected the Medium difficulty level.\n";
                break;
            case 3:
                $maxAttempts = 3;
                echo "Great! You have selected the Hard difficulty level.\n";
                break;        
            default : exit(1);
        };   
        return [$maxAttempts, $level];
    }

    private function startGuess($maxAttempts, $level)
    {
        $currentAttempt = 0;
        $myGuess = 0;
        $numberToGuess = rand(1, 100);

        do{
            echo "Enter your guess: ";
            $myGuess = trim(fgets(fopen ("php://stdin","r")));
            if($myGuess < 1 || $myGuess > 100){
                echo "Please enter a valid number between 1 and 100.\n";
                continue;
            }
        
            $message = $myGuess < $numberToGuess ? "greater" : "less";
            if($myGuess == $numberToGuess){
                echo "Congratulations! You guessed the correct number in $currentAttempt attempts.\n";
                
                $this->showTimeTaken();
                $currentAttempt = $maxAttempts;
                break;
            }else{
                echo "Incorrect! The number is $message than $myGuess\n";
            }
            $currentAttempt++;
        }while ($currentAttempt < $maxAttempts);
        $this->trackHighScoreByLevel($currentAttempt, $level);
        if($myGuess != $numberToGuess)
            echo "Sorry, you've used all your chances. The correct number was: $numberToGuess\n";   
    }

    private function askPlayAgain()
    {
        $myRequest = null;
        do{
            echo "Would you like to play again? (yes/no): ";
            $myRequest = trim(strtolower(fgets(fopen ("php://stdin","r"))));    
        }while($myRequest != 'yes' && $myRequest != 'no');

        if($myRequest == 'yes'){
            echo "Starting a new game...\n\n";
        } else {
            echo "Thank you for playing! Goodbye!\n";
            $this->isExit = true;
        }
    }

    private function showTimeTaken()
    {
        $this->timeEnd = time();
        $timeTaken = $this->timeEnd - $this->timeStart;
        echo "Time taken: $timeTaken seconds.\n";
    }

    /** 
     * @des Keep track of the user's high score (i.e., the fewest number of attempts it took to guess the number under a specific difficulty level).
     */
    private function trackHighScoreByLevel($attempts, $level)
    {
        if(!isset($this->trackingHighScore[$level])){
            $this->trackingHighScore[$level] = [$attempts];
            echo "New high score for $level level: $attempts attempts!\n";
        }else{
            $this->trackingHighScore[$level][] = $attempts;
        }
        $highScores = $this->trackingHighScore[$level];
        sort($highScores);

        $this->trackingHighScore[$level] = $highScores;
    }

    private function showTrackingHighScore()
    {
        echo "=================== My High Scores ===================\n";
        foreach($this->trackingHighScore as $level => $scores){
            echo "Level $level high scores:\n";
            foreach($scores as $score){
                echo "- " . $score . " attempts\n";
            }
        }
    }
}