<?php
include "../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>PHP Form Validation</title>
    <link rel="stylesheet" href="../Design/Design.css">
</head>

<body>

    <h1>PHP Form Validation</h1>

    <form method="post" action="">


        <div class="form-group">
            <label for="Name">Name:</label>

            <div class="input-group">
                <input type="text" id="Name" name="Name"
                    value="<?php echo htmlspecialchars($Name); ?>">

                <span class="error">
                    <?php echo $NameError; ?>
                </span>
            </div>
        </div>


        <div class="form-group">
            <label for="Email">E-mail:</label>

            <div class="input-group">
                <input type="text" id="Email" name="Email"
                    value="<?php echo htmlspecialchars($Email); ?>">

                <span class="error">
                    <?php echo $EmailError; ?>
                </span>
            </div>
        </div>


        <div class="form-group">
            <label for="Website">Website:</label>

            <div class="input-group">
                <input type="text" id="Website" name="Website"
                    value="<?php echo htmlspecialchars($Website); ?>">

                <span class="error">
                    <?php echo $WebsiteError; ?>
                </span>
            </div>
        </div>


        <div class="form-group">
            <label for="Comment">Comment:</label>

            <div class="input-group">
                <textarea id="Comment" name="Comment"><?php echo htmlspecialchars($Comment); ?></textarea>

                <span class="error">
                    <?php echo $CommentError; ?>
                </span>
            </div>
        </div>


        <div class="form-group">
            <label>Gender:</label>

            <div class="input-group">

                <input type="checkbox" id="Female" name="Gender[]" value="Female"
                    <?php if (in_array("Female", $Gender)) echo "checked"; ?>>
                <label for="Female" class="gender-option">Female</label>

                <input type="checkbox" id="Male" name="Gender[]" value="Male"
                    <?php if (in_array("Male", $Gender)) echo "checked"; ?>>
                <label for="Male" class="gender-option">Male</label>

                <input type="checkbox" id="Other" name="Gender[]" value="Other"
                    <?php if (in_array("Other", $Gender)) echo "checked"; ?>>
                <label for="Other" class="gender-option">Other</label>

                <span class="error">
                    <?php echo $GenderError; ?>
                </span>

            </div>
        </div>


        <input type="submit" id="submit" value="Submit">

    </form>

</body>
</html>