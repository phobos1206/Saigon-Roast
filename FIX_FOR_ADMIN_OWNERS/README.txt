For Phuong Anh / Thai (admin area).
Copy OrderController.php over  CODE/app/Http/Controllers/Admin/OrderController.php
(skip it if you already fixed these two lines yourselves).

What was wrong in the original file:
 - line 48 and line 83: double quotes inside a double-quoted string -> PHP "syntax error", the whole admin
   orders page could not load. The inner quotes are now escaped (\").
 - line 83 used $updatedOrder->order_code, but the column is called order_number.
