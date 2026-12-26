USE shop;
-- 1
SELECT name FROM products WHERE stock = 0;
-- 2
SELECT c.name, COUNT(p.id) AS total
FROM categories c LEFT JOIN products p ON p.category_id = c.id
GROUP BY c.id, c.name;
-- 3
SELECT cu.name FROM customers cu
LEFT JOIN orders o ON o.customer_id = cu.id
WHERE o.id IS NULL;
-- 4
SELECT p.name, SUM(oi.quantity) AS sold
FROM order_items oi JOIN products p ON p.id = oi.product_id
GROUP BY p.id, p.name ORDER BY sold DESC LIMIT 1;
-- 5
SELECT DATE_FORMAT(o.ordered_at, '%Y-%m') AS month,
       SUM(oi.quantity * oi.unit_price) AS revenue
FROM orders o JOIN order_items oi ON oi.order_id = o.id
GROUP BY month ORDER BY month;
