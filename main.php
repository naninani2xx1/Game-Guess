<?php
require 'game.php';

$game = new GameGuess();
$game->run();


// $isExit = false;
// $timeStart = null;
// $timEnd = null;
// // Source - https://stackoverflow.com/a
// // Posted by anubhava, modified by community. See post 'Timeline' for change history
// // Retrieved 2025-12-04, License - CC BY-SA 4.0
// while(!$isExit){
//     echo "Please select the difficulty level:\n";
//     echo "1. Easy (10 chances)\n";
//     echo "2. Medium (5 chances)\n";
//     echo "3. Hard (3 chances)\n";
//     $maxAttempts = 0;
//     $fin = fopen ("php://stdin","r");
//     $attempts = fgets($fin);
//     echo "Enter your choice: $attempts\n\n";
    
//     switch($attempts){
//         case 1:
//             $maxAttempts = 10;
//             echo "Great! You have selected the Easy difficulty level.\n";
//             break;
//         case 2:
//             $maxAttempts = 5;
//             echo "Great! You have selected the Medium difficulty level.\n";
//             break;
//         case 3:
//             $maxAttempts = 3;
//             echo "Great! You have selected the Hard difficulty level.\n";
//             break;        
//         default : exit(1);
//     };    
//     echo "Let's start the game!\n";

//     //start playing
//     $timeStart = time();
//     startPlay($maxAttempts);
// }

// function startPlay($maxAttempts)
// {
//     $currentAttempt = 0;
//     $myGuess = 0;
//     $numberToGuess = rand(1, 100);
//     do{
//         echo "Enter your guess: ";
//         $data = fopen ("php://stdin","r");
//         $myGuess = fgets($data);
    
//         $message = $myGuess < $numberToGuess ? "greater" : "less";
//         if($myGuess == $numberToGuess){
//             echo "Congratulations! You guessed the correct number in $currentAttempt attempts.\n";
            
//             global $timeEnd;
//             $timeEnd = time();
//             $timeTaken = $timeEnd - $GLOBALS['timeStart'];
//             echo "Time taken: $timeTaken seconds.\n";

//             $currentAttempt = $maxAttempts;
//             break;
//         }else{
//             echo "Incorrect! The number is $message than $myGuess\n";
//         }
//         $currentAttempt++;
//     }while ($currentAttempt < $maxAttempts);

//     if($myGuess != $numberToGuess)
//         echo "Sorry, you've used all your chances. The correct number was: $numberToGuess\n";
    
//     $myRequest = null;
//     do{
//         echo "Would you like to play again? (yes/no): ";
//         $myRequest = trim(strtolower(fgets(fopen ("php://stdin","r"))));    
//     }while($myRequest != 'yes' && $myRequest != 'no');

//     if($myRequest == 'yes'){
//         echo "Starting a new game...\n\n";
//     } else {
//         echo "Thank you for playing! Goodbye!\n";
//         global $isExit;
//         $isExit = true;
//         exit(1);
//     }
// }
