-- Drop existing tables to reset schema
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `stores`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `stores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT 'default_store.jpg',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `store_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT 'default.jpg',
  `stock` int(11) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT 'M-Pesa',
  `shipping_address` text NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Admin
INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert Stores (Total 20)
INSERT INTO `stores` (`name`, `description`, `image`) VALUES
('Tech World', 'Best electronics in town', 'tech.jpg'),
('Fashion Hub', 'Latest trends and styles', 'fashion.jpg'),
('Fresh Grocers', 'Daily fresh produce', 'grocery.jpg'),
('QuickMart', 'Your neighborhood supermarket', 'supermarket.jpg'),
('Chicken Inn', 'Luv Dat Chicken', 'chicken.jpg'),
('Pizza Planet', 'Best Pizza in the galaxy', 'pizza.jpg'),
('The Cellar', 'Premium Wines and Spirits', 'liquor.jpg'),
('Drinks 24/7', 'Party drinks delivered fast', 'drinks.jpg'),
('Burger King', 'Taste is King', 'burgerking.jpg'),
('KFC', 'Finger Lickin Good', 'kfc.jpg'),
('Galitos', 'Flame Grilled Chicken', 'galitos.jpg'),
('Naivas', 'Kenyas Supermarket', 'naivas.jpg'),
('Carrefour', 'More for you', 'carrefour.jpg'),
('Chandarana', 'Foodplus Supermarket', 'chandarana.jpg'),
('Goodlife Pharmacy', 'Health and Beauty', 'goodlife.jpg'),
('MediaMart', 'Home Appliances', 'mediamart.jpg'),
('Wine & More', 'Exclusive Liquor Store', 'wineandmore.jpg'),
('The Bakers', 'Freshly Baked Goodness', 'baker.jpg'),
('Butchery 101', 'Premium Cuts', 'butchery.jpg'),
('PetStore', 'Everything for your pet', 'petstore.jpg');

-- Insert Products (Linked to Stores) with Discounts
INSERT INTO `products` (`store_id`, `name`, `description`, `price`, `old_price`, `image`, `stock`) VALUES
(1, 'Smartphone X', 'Latest model', 699.99, 799.99, 'phone.jpg', 50),
(1, 'Laptop Pro', 'High performance', 1200.00, NULL, 'laptop.jpg', 30),
(2, 'Denim Jacket', 'Stylish blue jacket', 49.99, 65.00, 'jacket.jpg', 100),
(3, 'Apples (1kg)', 'Fresh red apples', 5.00, NULL, 'apple.jpg', 200),
(4, 'Milk (500ml)', 'Fresh dairy milk', 1.50, NULL, 'milk.jpg', 100),
(4, 'Bread', 'Whole wheat bread', 2.00, 2.50, 'bread.jpg', 50),
(5, '2 Piece Chicken', '2 pieces of fried chicken + chips', 8.00, 10.00, 'chicken_meal.jpg', 500),
(5, 'Family Feast', '8 pieces chicken + large chips + soda', 25.00, 30.00, 'family_feast.jpg', 100),
(6, 'Pepperoni Pizza', 'Large pepperoni pizza', 12.00, 15.00, 'pizza_pep.jpg', 50),
(7, 'Red Wine', 'Aged Cabernet Sauvignon', 25.00, NULL, 'wine.jpg', 40),
(8, 'Beer 6-Pack', 'Cold lager beer', 10.00, 12.00, 'beer.jpg', 60),

-- New Products for New Stores
(9, 'Whopper Meal', 'Legendary burger with fries', 9.50, 11.50, 'whopper.jpg', 100),
(10, 'Bucket of 10', '10pcs Original Recipe', 18.00, 22.00, 'bucket.jpg', 80),
(11, 'Full Chicken', 'Lemon & Herb Full Chicken', 15.00, NULL, 'full_chicken.jpg', 60),
(12, 'Sugar (2kg)', 'Premium white sugar', 3.00, NULL, 'sugar.jpg', 300),
(13, 'Rice (5kg)', 'Basmati Rice', 12.00, 15.00, 'rice.jpg', 150),
(14, 'Imported Cheese', 'Gouda Cheese (500g)', 8.00, NULL, 'cheese.jpg', 40),
(15, 'Vitamin C', 'Immunity Booster 1000mg', 10.00, 14.00, 'vitaminc.jpg', 200),
(15, 'Painkillers', 'Effective pain relief', 5.00, NULL, 'painkillers.jpg', 500),
(16, 'Smart TV 55"', '4K UHD Smart TV', 450.00, 550.00, 'tv.jpg', 10),
(16, 'Blender', 'High speed blender', 40.00, NULL, 'blender.jpg', 25),
(17, 'Gin 750ml', 'London Dry Gin', 20.00, 25.00, 'gin.jpg', 40),
(18, 'Chocolate Cake', 'Rich dark chocolate cake', 25.00, NULL, 'cake.jpg', 10),
(18, 'Croissants (4pk)', 'Butter croissants', 6.00, 8.00, 'croissant.jpg', 30),
(19, 'Steak (1kg)', 'Premium Rump Steak', 15.00, NULL, 'steak.jpg', 40),
(20, 'Dog Food (10kg)', 'Premium Dog Food', 35.00, 45.00, 'dogfood.jpg', 20);
