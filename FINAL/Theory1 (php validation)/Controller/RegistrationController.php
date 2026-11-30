<?php

function validateName($Name)
{
    if ($Name == "")
    {
        return "* Name is required";
    }

    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "* Name must start with a letter";
    }

    return "";
}


function validateEmail($Email)
{
    if ($Email == "")
    {
        return "* Email is required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "* Enter a valid email";
    }

    return "";
}


function validateWebsite($Website)
{
    if ($Website == "")
    {
            return "* Website is required";   
    }

    return "";
}


function validateComment($Comment)
{
    if ($Comment == "")
    {
        return "* Comment is required";
    }

    return "";
}


function validateGender($Gender)
{
    if ($Gender == array())
    {
        return "* Gender is required";
    }

    return "";
}


$Name = "";
$Email = "";
$Website = "";
$Comment = "";
$Gender = array();

$NameError = "";
$EmailError = "";
$WebsiteError = "";
$CommentError = "";
$GenderError = "";


if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Website = trim($_POST["Website"] ?? "");
    $Comment = trim($_POST["Comment"] ?? "");
    $Gender = $_POST["Gender"] ?? array();


    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $CommentError = validateComment($Comment);
    $GenderError = validateGender($Gender);


    if ($NameError == "" &&
        $EmailError == "" &&
        $WebsiteError == "" &&
        $CommentError == "" &&
        $GenderError == "")
    {
        header("Location: Login.php");
        exit();
    }
}

?>