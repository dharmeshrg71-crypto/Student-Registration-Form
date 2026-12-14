<?php
header("Content-Type: text/css");
?>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    padding: 40px 20px;
}

.container {
    max-width: 600px;
    margin: 30px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

h1 {
    text-align: center;
    color: #174a7e;
    margin-bottom: 25px;
}

.success {
    color: green;
    margin-bottom: 15px;
}

.message {
    text-align: center;
    color: #777;
    margin-bottom: 25px;
}

h3 {
    margin-bottom: 15px;
    color: #222;
}

label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

input, select, textarea {
    display: block;
    width: 100%;
    padding: 11px;
    margin-top: 7px;
    border: 1px solid #bbb;
    border-radius: 6px;
    font-size: 15px;
}

textarea {
    resize: vertical;
}

small {
    display: block;
    color: #555;
    margin-top: 5px;
}

button {
    width: 100%;
    padding: 13px;
    margin-top: 22px;
    background: #1769aa;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #104b7c;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
    word-break: break-word;
}

th {
    background: #eef1ff;
    color: #222;
    width: 40%;
}

a {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #1769aa;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

@media (max-width: 500px) {
    .container {
        padding: 20px;
    }

    th, td {
        padding: 8px;
        font-size: 13px;
    }
}
