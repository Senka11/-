<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];
    $cart_data = $_POST['cart_data'];

    $to = "sers9547@gmail.com"; // заміни на свою пошту
    $subject = "Нове замовлення від $fullname";

    $message = "Замовлення:\n";
    $cart = json_decode($cart_data, true);
    foreach($cart as $item){
        $message .= $item['name'] . " - " . $item['price'] . " грн\n";
    }
    $message .= "\nДані покупця:\n";
    $message .= "ФІО: $fullname\n";
    $message .= "Адреса: $address\n";
    $message .= "Спосіб оплати: $payment\n";

    $headers = "From: no-reply@mysite.com";

    if(mail($to, $subject, $message, $headers)){
        echo "Замовлення відправлено!";
        echo "<br><a href='index.html'>Повернутися на головну</a>";
        // Очистка корзини після замовлення
        echo "<script>localStorage.removeItem('cart');</script>";
    } else {
        echo "Помилка при відправці!";
    }
} else {
    echo "Невірний запит";
}
?>
