<!DOCTYPE html>
<html>
<head>
    <title>Grade Calculator</title>


    <link rel="stylesheet" href="style.css">

    <?php
    //ginawa kong minimal lang yung design sir para hinde masyado masakit sa mata para maging chill lang yung itsura//
    ?>
</head>
<body>
    <div class="container">
        <h1>Grade Calculator</h1>
        <p>Weights: Quiz (30%), Assignment (30%), Exam (40%)</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="quiz">Quiz Score (0-100):</label>
                <input type="number" id="quiz" name="quiz" min="0" max="100" step="0.01" required 
                       value="<?php echo isset($_POST['quiz']) ? $_POST['quiz'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="assignment">Assignment Score (0-100):</label>
                <input type="number" id="assignment" name="assignment" min="0" max="100" step="0.01" required 
                       value="<?php echo isset($_POST['assignment']) ? $_POST['assignment'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="exam">Exam Score (0-100):</label>
                <input type="number" id="exam" name="exam" min="0" max="100" step="0.01" required 
                       value="<?php echo isset($_POST['exam']) ? $_POST['exam'] : ''; ?>">
            </div>
            
            <button type="submit" name="calculate">Calculate Grade</button>
        </form>
        
        <?php
        //Sa part nato sir, Kapag na submit mona sa form, ito ang part nagpoproseso at mag calculate ng grade//

        if (isset($_POST['calculate'])) {
            $quiz = $_POST['quiz'];
            $assignment = $_POST['assignment'];
            $exam = $_POST['exam'];
            
            $error = "";
          
        // Dito naman sir, Sini-sigurado na ang mga score dito ay mga number sa pagitan ng 0 hanggang 100//    
            
            if (!is_numeric($quiz) || $quiz < 0 || $quiz > 100) {
                $error = "Quiz score must be a number between 0 and 100.";
            }
            elseif (!is_numeric($assignment) || $assignment < 0 || $assignment > 100) {
                $error = "Assignment score must be a number between 0 and 100.";
            }
            elseif (!is_numeric($exam) || $exam < 0 || $exam > 100) {
                $error = "Exam score must be a number between 0 and 100.";
            }
            // Kapag walang namang error sir, dito cinacalculate na ang weighted average//
            
            if (empty($error)) {
                $quiz_weight = 0.30;
                $assignment_weight = 0.30;
                $exam_weight = 0.40;
             
            // Cinacalculate na dito ang weighted at grade..//    
                
                $weighted_average = ($quiz * $quiz_weight)
                + ($assignment * $assignment_weight)
                + ($exam * $exam_weight);
                
                if ($weighted_average >= 90) {
                    $letter_grade = "A is Outstanding";
                } elseif ($weighted_average >= 80) {
                    $letter_grade = "B is Very Satisfactory";
                } elseif ($weighted_average >= 70) {
                    $letter_grade = "C is Satisfactory";
                } elseif ($weighted_average >= 60) {
                    $letter_grade = "D is Fairly Satisfactory";
                } else {
                    $letter_grade = "F is Failed";
                }

             // Dito naman sir, malalaman mona ang result//    
                
                echo "<div class='result'>";
                echo "<h2>Result</h2>";
                echo "<p>Weighted Average: " . number_format($weighted_average, 2) . "</p>";
                echo "<p>Letter Grade: $letter_grade</p>";
                echo "</div>";
            } else {
                echo "<p class='error'>$error</p>";
            }
        }
        ?>
    </div>
</body>
</html>

