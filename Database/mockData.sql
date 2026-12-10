-- =====================================
-- SMARTBASE MOCK DATA
-- =====================================

-- 1. LOCATIONS
INSERT INTO location
(LocationID, City, State, County, Latitude, Longitude, Timezone)
VALUES
(1, 'Moscow', 'Idaho', 'Latah', 46.7324, -117.0002, 'America/Los_Angeles'),
(2, 'Pullman', 'Washington', 'Whitman', 46.7298, -117.1817, 'America/Los_Angeles'),
(3, 'Lewiston', 'Idaho', 'Nez Perce', 46.4004, -117.0012, 'America/Los_Angeles');


-- 2. STORES
INSERT INTO store
(StoreID, LocationID, Name, Type, PriceRating, HoursOfOperation, CustomerReviews, BannerURL)
VALUES
(1, 1, "Moscow Farmer's Market", "Farmer's Market", 2, '8 AM - 1 PM Saturdays', 4.20, 'Assets/MoscowFarmersMarket.png'),
(2, 1, 'Moscow Food Co-op', 'Grocery', 2, '6:30 AM - 9 PM Daily', 4.50, 'Assets/MoscowCoop.png'),
(3, 2, 'Pullman Market', 'Grocery', 2, '8 AM - 9 PM Daily', 4.10, 'Assets/PullmanMarket.png'),
(4, 2, 'Pullman Grocery Outlet', 'Grocery', 3, '8 AM - 9 PM Daily', 4.30, 'Assets/PullmanGroceryOutlet.png'),
(5, 3, 'Lewiston Albertsons', 'Grocery', 2, '5 AM - 12 PM Daily', 4.00, 'Assets/LewistonAlbertsons.png'),
(6, 3, 'Lewiston A & B Foods', 'Grocery', 1, '7 AM - 10 PM Daily', 4.40, 'Assets/LewistonAB.png'),
(7, 1, 'Moscow Walmart', 'Department', 1, '6 AM - 11 PM Daily', 4.0, 'Assets/Walmart.jpg'),
(8, 1, 'Moscow WinCo Foods', 'Grocery', 1, 'Open 24 Hours', 4.5, 'Assets/WinCo.jpg'),
(9, 1, 'Moscow SafeWay', 'Grocery', 3, '6 AM - 12 AM Daily', 4.2, 'Assets/Safeway.jpg'),
(10, 1, 'Moscow Target', 'Department', 2, '7 AM - 10 PM Daily', 4.0, 'Assets/Target.jpg'),
(11, 2, 'Pullman Walmart', 'Department', 1, '6 AM - 11 PM Daily', 4.0, 'Assets/Walmart.jpg'),
(12, 1, 'Moscow Home Depot', 'Hardware', 3, '6 AM - 9 PM Daily', 3.8, 'Assets/HomeDepot.jpg');

-- 3. CATEGORIES

INSERT INTO item
(ItemID, ParentItemID, ItemName, Description, ItemType)
VALUES

-- MAIN CATEGORIES
(1, NULL, 'Food', 'Food and grocery products', 'Category'),
(2, NULL, 'Clothes', 'Clothing and accessories', 'Category'),
(3, NULL, 'Home', 'Household and home improvement products', 'Category'),
(4, NULL, 'Entertainment', 'Entertainment and recreational products', 'Category'),
(5, NULL, 'Medicine', 'Over-the-counter medicines and medical supplies', 'Category'),

-- FOOD SUBCATEGORIES
(6, 1, 'Dairy', 'Milk and cheese products', 'Category'),
(7, 1, 'Produce', 'Fresh fruits and vegetables', 'Category'),
(8, 1, 'Meat', 'Meat and seafood products', 'Category'),
(9, 1, 'Bread', 'Bread and bakery products', 'Category'),
(10, 1, 'Canned', 'Canned food products', 'Category'),
(11, 1, 'Boxed', 'Boxed and packaged food products', 'Category'),
(12, 1, 'Bottled', 'Bottled food and beverage products', 'Category'),

-- CLOTHES SUBCATEGORIES
(13, 2, 'Shirts', 'Shirts and tops', 'Category'),
(14, 2, 'Pants', 'Pants and trousers', 'Category'),
(15, 2, 'Outerwear', 'Outer clothing and cold weather apparel', 'Category'),
(16, 2, 'Socks', 'Various types of socks', 'Category'),
(17, 2, 'Accessories', 'Clothing accessories and jewelry', 'Category'),
(18, 2, 'Headwear', 'Hats and other headwear', 'Category'),

-- HOME SUBCATEGORIES
(19, 3, 'Appliances', 'Household appliances and equipment', 'Category'),
(20, 3, 'Furniture', 'Household furniture', 'Category'),
(21, 3, 'Chemicals', 'Household cleaning chemicals and supplies', 'Category'),
(22, 3, 'Office Supplies', 'Office and school supplies', 'Category'),
(23, 3, 'Hardware', 'Hardware and building supplies', 'Category'),

-- ENTERTAINMENT SUBCATEGORIES
(24, 4, 'Music', 'Music and audio media', 'Category'),
(25, 4, 'Movies', 'Movies and film media', 'Category'),
(26, 4, 'Books', 'Books and reading materials', 'Category'),
(27, 4, 'Games', 'Video games and tabletop games', 'Category'),

-- MEDICINE SUBCATEGORIES
(28, 5, 'Bandages', 'Bandages and wound care supplies', 'Category'),
(29, 5, 'Cold and Flu', 'Cold and flu products', 'Category'),
(30, 5, 'Over-the-Counter', 'Nonprescription medications', 'Category'),

-- DAIRY
(31, 6, 'Milk', 'Milk and milk alternatives', 'Category'),
(32, 6, 'Cheese', 'Cheese products', 'Category'),

-- PRODUCE
(33, 7, 'Vegetables', 'Fresh vegetables', 'Category'),
(34, 7, 'Fruit', 'Fresh fruits', 'Category'),

-- MEAT
(35, 8, 'Fish', 'Fish and seafood', 'Category'),
(36, 8, 'Beef', 'Beef products', 'Category'),
(37, 8, 'Poultry', 'Chicken and other poultry', 'Category'),
(38, 8, 'Pork', 'Pork products', 'Category'),
(39, 8, 'Lamb', 'Lamb products', 'Category'),
(40, 8, 'Mixed', 'Mixed meat products', 'Category'),

-- BREAD
(41, 9, 'Loaf', 'Whole and unsliced bread loaves', 'Category'),
(42, 9, 'Sliced', 'Pre-sliced bread', 'Category'),
(43, 9, 'Bagel', 'Bagels and similar bakery products', 'Category'),

-- SHIRTS
(44, 13, 'Formal', 'Formal and dress shirts', 'Category'),
(45, 13, 'Tees', 'T-shirts and casual short-sleeve shirts', 'Category'),
(46, 13, 'Long-Sleeve', 'Long-sleeve shirts', 'Category'),

-- PANTS
(47, 14, 'Jeans', 'Denim jeans', 'Category'),
(48, 14, 'Sweatpants', 'Casual sweatpants', 'Category'),
(49, 14, 'Khakis', 'Khaki pants and trousers', 'Category'),
(50, 14, 'Corduroy', 'Corduroy pants', 'Category'),

-- OUTERWEAR
(51, 15, 'Jackets', 'Jackets and coats', 'Category'),
(52, 15, 'Sweaters', 'Sweaters and knitted clothing', 'Category'),
(53, 15, 'Sweatshirts', 'Casual sweatshirts', 'Category'),

-- SOCKS
(54, 16, 'Ankle', 'Ankle-length socks', 'Category'),
(55, 16, 'Thigh', 'Thigh-high socks', 'Category'),
(56, 16, 'Shin', 'Shin-length socks', 'Category'),
(57, 16, 'Invisible', 'No-show socks', 'Category'),

-- ACCESSORIES
(58, 17, 'Necklaces', 'Necklaces and pendants', 'Category'),
(59, 17, 'Bracelets', 'Bracelets and wrist accessories', 'Category'),
(60, 17, 'Earrings', 'Earrings and ear accessories', 'Category'),
(61, 17, 'Cufflinks', 'Formal cufflinks', 'Category'),

-- HEADWEAR
(62, 18, 'Hats', 'Hats and caps', 'Category'),
(63, 18, 'Bandanas', 'Bandanas and head wraps', 'Category'),
(64, 18, 'Hairbands', 'Hairbands and headbands', 'Category'),

-- APPLIANCES
(65, 19, 'Cleaning', 'Cleaning appliances', 'Category'),
(66, 19, 'Kitchen', 'Kitchen appliances', 'Category'),
(67, 19, 'Television', 'Televisions and television equipment', 'Category'),
(68, 19, 'Gardening', 'Gardening equipment and appliances', 'Category'),

-- FURNITURE
(69, 20, 'Couches', 'Couches and sofas', 'Category'),
(70, 20, 'Tables', 'Household tables', 'Category'),
(71, 20, 'Chairs', 'Household chairs', 'Category'),
(72, 20, 'Beds', 'Beds and bed frames', 'Category'),

-- MUSIC
(73, 24, 'Vinyl', 'Vinyl records', 'Category'),
(74, 24, 'Cassette', 'Cassette tapes', 'Category'),
(75, 24, 'CD', 'Compact discs', 'Category'),

-- BANDAGES
(76, 28, 'Adhesive', 'Adhesive bandages', 'Category'),
(77, 28, 'Gauze', 'Gauze and wound dressings', 'Category'),
(78, 28, 'Liquid', 'Liquid bandage products', 'Category'),

-- OVER-THE-COUNTER
(79, 30, 'Acetaminophen', 'Acetaminophen products', 'Category'),
(80, 30, 'Ibuprofen', 'Ibuprofen products', 'Category'),
(81, 30, 'Antacids', 'Antacid products', 'Category'),

-- JACKET TYPES
(82, 51, 'Formal', 'Formal jackets', 'Category'),
(83, 51, 'Rain', 'Rain jackets', 'Category'),
(84, 51, 'Warmth', 'Insulated and winter jackets', 'Category'),
(85, 51, 'Casual', 'Casual everyday jackets', 'Category'),

-- CANNED
(86, 10, 'Beans', 'Canned beans', 'Category'),
(87, 10, 'Soup', 'Canned soups', 'Category'),

-- BOTTLED
(88, 12, 'Drinks', 'Bottled beverages', 'Category'),
(89, 88, 'Alcoholic', 'Alcoholic beverages', 'Category'),
(90, 88, 'Energy', 'Energy drinks', 'Category'),

-- BOXED
(91, 11, 'Cereal', 'Breakfast cereals', 'Category'),
(92, 11, 'Coffee', 'Packaged coffee products', 'Category'),
(93, 11, 'Baking Mixes', 'Packaged baking mixes', 'Category'),

-- OFFICE SUPPLIES
(94, 22, 'Notebooks', 'Notebooks and paper products', 'Category'),
(95, 22, 'Writing Utensils', 'Pens, pencils, and markers', 'Category'),

-- GAMES
(96, 27, 'Tabletop', 'Board games and tabletop games', 'Category'),
(97, 27, 'Video Games', 'Video games and gaming software', 'Category'),

-- HARDWARE
(98, 23, 'Electric', 'Electrical supplies', 'Category'),
(99, 23, 'Gas-Powered', 'Gas-powered equipment', 'Category'),
(100, 23, 'Tools', 'Hand tools and power tools', 'Category'),
(101, 23, 'Wood', 'Lumber and woodworking materials', 'Category'),
(102, 23, 'Fasteners', 'Nails, screws, and fasteners', 'Category');



-- 4. PRODUCTS


INSERT INTO item
(ItemID, ParentItemID, ItemName, Description, ItemType)
VALUES

-- MILK (31)
(1001, 31, 'Whole Milk', 'One gallon of whole milk', 'Product'),
(1002, 31, 'Almond Milk', 'Half gallon of unsweetened almond milk', 'Product'),
(1003, 31, 'Oat Milk', 'Half gallon of oat milk', 'Product'),
(1004, 31, '2% Milk', 'One gallon of reduced-fat milk', 'Product'),

-- CHEESE (32)
(1005, 32, 'Cheddar Cheese', 'One package of cheddar cheese', 'Product'),
(1006, 32, 'Mozzarella Cheese', 'One package of mozzarella cheese', 'Product'),
(1007, 32, 'Swiss Cheese', 'One package of sliced Swiss cheese', 'Product'),

-- VEGETABLES (33)
(1008, 33, 'Russet Potatoes', 'Five-pound bag of russet potatoes', 'Product'),
(1009, 33, 'Roma Tomatoes', 'One pound of fresh Roma tomatoes', 'Product'),
(1010, 33, 'Broccoli', 'One fresh head of broccoli', 'Product'),
(1011, 33, 'Carrots', 'One-pound bag of carrots', 'Product'),

-- FRUIT (34)
(1012, 34, 'Apples', 'One pound of fresh apples', 'Product'),
(1013, 34, 'Bananas', 'One pound of bananas', 'Product'),
(1014, 34, 'Strawberries', 'One-pound package of strawberries', 'Product'),
(1015, 34, 'Oranges', 'One pound of fresh oranges', 'Product'),

-- FISH (35)
(1016, 35, 'Atlantic Salmon', 'One-pound salmon fillet', 'Product'),
(1017, 35, 'Tilapia Fillets', 'One-pound package of tilapia fillets', 'Product'),

-- BEEF (36)
(1018, 36, 'Ground Beef', 'One-pound package of ground beef', 'Product'),
(1019, 36, 'Beef Steak', 'One-pound beef sirloin steak', 'Product'),

-- POULTRY (37)
(1020, 37, 'Chicken Breast', 'One-pound package of chicken breast', 'Product'),
(1021, 37, 'Chicken Thighs', 'One-pound package of chicken thighs', 'Product'),

-- PORK (38)
(1022, 38, 'Ground Pork', 'One-pound package of ground pork', 'Product'),
(1023, 38, 'Pork Chops', 'One-pound package of pork chops', 'Product'),

-- LAMB (39)
(1024, 39, 'Ground Lamb', 'One-pound package of ground lamb', 'Product'),
(1025, 39, 'Lamb Chops', 'One-pound package of lamb chops', 'Product'),

-- MIXED MEAT (40)
(1026, 40, 'Italian Sausage', 'One-pound package of Italian sausage', 'Product'),
(1027, 40, 'Beef and Pork Meatballs', 'One-pound package of mixed meatballs', 'Product'),

-- LOAF BREAD (41)
(1028, 41, 'Sourdough Loaf', 'One unsliced sourdough bread loaf', 'Product'),
(1029, 41, 'French Bread Loaf', 'One French bread loaf', 'Product'),

-- SLICED BREAD (42)
(1030, 42, 'White Sandwich Bread', 'One loaf of sliced white bread', 'Product'),
(1031, 42, 'Whole Wheat Bread', 'One loaf of sliced whole wheat bread', 'Product'),

-- BAGELS (43)
(1032, 43, 'Plain Bagels', 'Package of six plain bagels', 'Product'),
(1033, 43, 'Everything Bagels', 'Package of six everything bagels', 'Product'),

-- FORMAL SHIRTS (44)
(1034, 44, 'White Dress Shirt', 'Formal white button-up shirt', 'Product'),
(1035, 44, 'Blue Dress Shirt', 'Formal blue button-up shirt', 'Product'),

-- TEES (45)
(1036, 45, 'Basic Cotton T-Shirt', 'Plain cotton short-sleeve T-shirt', 'Product'),
(1037, 45, 'Graphic T-Shirt', 'Printed graphic short-sleeve T-shirt', 'Product'),

-- LONG-SLEEVE SHIRTS (46)
(1038, 46, 'Basic Long-Sleeve Shirt', 'Plain cotton long-sleeve shirt', 'Product'),
(1039, 46, 'Thermal Long-Sleeve Shirt', 'Thermal long-sleeve shirt', 'Product'),

-- JEANS (47)
(1040, 47, 'Blue Denim Jeans', 'Standard blue denim jeans', 'Product'),
(1041, 47, 'Black Denim Jeans', 'Standard black denim jeans', 'Product'),

-- SWEATPANTS (48)
(1042, 48, 'Gray Sweatpants', 'Gray cotton sweatpants', 'Product'),
(1043, 48, 'Black Sweatpants', 'Black cotton sweatpants', 'Product'),

-- KHAKIS (49)
(1044, 49, 'Classic Khaki Pants', 'Classic tan khaki trousers', 'Product'),
(1045, 49, 'Black Khaki Pants', 'Black casual khaki trousers', 'Product'),

-- CORDUROY (50)
(1046, 50, 'Brown Corduroy Pants', 'Brown corduroy trousers', 'Product'),
(1047, 50, 'Black Corduroy Pants', 'Black corduroy trousers', 'Product'),

-- JACKETS: FORMAL (82)
(1048, 82, 'Black Blazer', 'Formal black blazer', 'Product'),
(1049, 82, 'Navy Suit Jacket', 'Formal navy suit jacket', 'Product'),

-- JACKETS: RAIN (83)
(1050, 83, 'Waterproof Rain Jacket', 'Lightweight waterproof rain jacket', 'Product'),
(1051, 83, 'Packable Rain Jacket', 'Lightweight packable rain jacket', 'Product'),

-- JACKETS: WARMTH (84)
(1052, 84, 'Insulated Winter Jacket', 'Insulated winter jacket', 'Product'),
(1053, 84, 'Down Jacket', 'Lightweight down-filled jacket', 'Product'),

-- JACKETS: CASUAL (85)
(1054, 85, 'Denim Jacket', 'Casual blue denim jacket', 'Product'),
(1055, 85, 'Windbreaker', 'Lightweight casual windbreaker', 'Product'),

-- SWEATERS (52)
(1056, 52, 'Crewneck Sweater', 'Cotton crewneck sweater', 'Product'),
(1057, 52, 'Wool Sweater', 'Wool knit sweater', 'Product'),

-- SWEATSHIRTS (53)
(1058, 53, 'Gray Sweatshirt', 'Plain gray crewneck sweatshirt', 'Product'),
(1059, 53, 'Hooded Sweatshirt', 'Basic hooded sweatshirt', 'Product'),

-- SOCKS
(1060, 54, 'Ankle Socks', 'Package of six ankle socks', 'Product'),
(1061, 55, 'Thigh-High Socks', 'Pair of thigh-high socks', 'Product'),
(1062, 56, 'Crew Socks', 'Package of six crew-length socks', 'Product'),
(1063, 57, 'No-Show Socks', 'Package of six no-show socks', 'Product'),

-- ACCESSORIES
(1064, 58, 'Silver Necklace', 'Simple silver-colored necklace', 'Product'),
(1065, 59, 'Leather Bracelet', 'Adjustable leather bracelet', 'Product'),
(1066, 60, 'Silver Earrings', 'Pair of silver-colored earrings', 'Product'),
(1067, 61, 'Silver Cufflinks', 'Pair of formal cufflinks', 'Product'),

-- HEADWEAR
(1068, 62, 'Baseball Cap', 'Adjustable baseball cap', 'Product'),
(1069, 63, 'Cotton Bandana', 'Square cotton bandana', 'Product'),
(1070, 64, 'Fabric Hairband', 'Fabric-covered hairband', 'Product'),

-- APPLIANCES: CLEANING
(1071, 65, 'Vacuum Cleaner', 'Upright household vacuum cleaner', 'Product'),
(1072, 65, 'Steam Mop', 'Electric household steam mop', 'Product'),

-- APPLIANCES: KITCHEN
(1073, 66, 'Microwave', 'Countertop microwave oven', 'Product'),
(1074, 66, 'Toaster', 'Two-slice electric toaster', 'Product'),
(1075, 66, 'Blender', 'Countertop kitchen blender', 'Product'),

-- APPLIANCES: TELEVISION
(1076, 67, '32-Inch Smart TV', '32-inch smart television', 'Product'),
(1077, 67, '55-Inch Smart TV', '55-inch smart television', 'Product'),

-- APPLIANCES: GARDENING
(1078, 68, 'Electric Lawn Mower', 'Electric push lawn mower', 'Product'),
(1079, 68, 'Electric Leaf Blower', 'Cordless electric leaf blower', 'Product'),

-- FURNITURE
(1080, 69, 'Two-Seat Sofa', 'Two-seat living room sofa', 'Product'),
(1081, 69, 'Three-Seat Sofa', 'Three-seat living room sofa', 'Product'),
(1082, 70, 'Coffee Table', 'Wooden living room coffee table', 'Product'),
(1083, 70, 'Dining Table', 'Four-person dining table', 'Product'),
(1084, 71, 'Office Chair', 'Adjustable office chair', 'Product'),
(1085, 71, 'Dining Chair', 'Wooden dining chair', 'Product'),
(1086, 72, 'Twin Bed Frame', 'Twin-size bed frame', 'Product'),
(1087, 72, 'Queen Bed Frame', 'Queen-size bed frame', 'Product'),

-- MUSIC
(1088, 73, 'Classic Rock Vinyl Record', 'Classic rock vinyl record', 'Product'),
(1089, 73, 'Jazz Vinyl Record', 'Jazz vinyl record', 'Product'),
(1090, 74, 'Blank Audio Cassette', 'Blank audio cassette tape', 'Product'),
(1091, 74, 'Pre-recorded Cassette', 'Pre-recorded music cassette', 'Product'),
(1092, 75, 'Music CD', 'Standard music compact disc', 'Product'),
(1093, 75, 'Compilation CD', 'Music compilation compact disc', 'Product'),

-- MOVIES
(1094, 25, 'Action Movie DVD', 'Action movie DVD', 'Product'),
(1095, 25, 'Comedy Movie Blu-ray', 'Comedy movie Blu-ray disc', 'Product'),

-- BOOKS
(1096, 26, 'Fiction Novel', 'Paperback fiction novel', 'Product'),
(1097, 26, 'Nonfiction Book', 'Paperback nonfiction book', 'Product'),
(1098, 26, 'Cookbook', 'Printed cooking and recipe book', 'Product'),

-- TABLETOP GAMES
(1099, 96, 'Chess Set', 'Standard wooden chess set', 'Product'),
(1100, 96, 'Monopoly Board Game', 'Classic property trading board game', 'Product'),
(1101, 96, 'Card Game', 'Standard playing card game', 'Product'),

-- VIDEO GAMES
(1102, 97, 'PC Video Game', 'Computer video game', 'Product'),
(1103, 97, 'Console Video Game', 'Console video game', 'Product'),

-- BANDAGES
(1104, 76, 'Adhesive Bandages', 'Box of assorted adhesive bandages', 'Product'),
(1105, 76, 'Fabric Bandages', 'Box of fabric adhesive bandages', 'Product'),
(1106, 77, 'Sterile Gauze Pads', 'Package of sterile gauze pads', 'Product'),
(1107, 77, 'Gauze Roll', 'Sterile gauze roll', 'Product'),
(1108, 78, 'Liquid Bandage', 'Bottle of liquid bandage', 'Product'),

-- COLD AND FLU
(1109, 29, 'Cough Drops', 'Package of throat lozenges', 'Product'),
(1110, 29, 'Saline Nasal Spray', 'Saline nasal spray', 'Product'),
(1111, 29, 'Cold Relief Tablets', 'Over-the-counter cold relief tablets', 'Product'),

-- OVER-THE-COUNTER
(1112, 79, 'Acetaminophen Tablets', 'Package of acetaminophen tablets', 'Product'),
(1113, 79, 'Acetaminophen Caplets', 'Package of acetaminophen caplets', 'Product'),
(1114, 80, 'Ibuprofen Tablets', 'Package of ibuprofen tablets', 'Product'),
(1115, 80, 'Ibuprofen Caplets', 'Package of ibuprofen caplets', 'Product'),
(1116, 81, 'Antacid Tablets', 'Package of antacid tablets', 'Product'),
(1117, 81, 'Liquid Antacid', 'Bottle of liquid antacid', 'Product'),

-- CANNED BEANS
(1118, 86, 'Black Beans', 'One can of black beans', 'Product'),
(1119, 86, 'Kidney Beans', 'One can of kidney beans', 'Product'),
(1120, 86, 'Pinto Beans', 'One can of pinto beans', 'Product'),

-- CANNED SOUP
(1121, 87, 'Tomato Soup', 'One can of tomato soup', 'Product'),
(1122, 87, 'Chicken Noodle Soup', 'One can of chicken noodle soup', 'Product'),
(1123, 87, 'Vegetable Soup', 'One can of vegetable soup', 'Product'),

-- ENERGY DRINKS
(1124, 90, 'Energy Drink', 'One 16-ounce energy drink', 'Product'),
(1125, 90, 'Sugar-Free Energy Drink', 'One 16-ounce sugar-free energy drink', 'Product'),

-- CEREAL
(1126, 91, 'Corn Flakes', 'Box of corn flakes cereal', 'Product'),
(1127, 91, 'Granola Cereal', 'Box of granola cereal', 'Product'),
(1128, 91, 'Oat Cereal', 'Box of oat-based breakfast cereal', 'Product'),

-- COFFEE
(1129, 92, 'Ground Coffee', 'One package of ground coffee', 'Product'),
(1130, 92, 'Instant Coffee', 'One jar of instant coffee', 'Product'),

-- BAKING MIXES
(1131, 93, 'Pancake Mix', 'Box of pancake mix', 'Product'),
(1132, 93, 'Brownie Mix', 'Box of brownie mix', 'Product'),
(1133, 93, 'Cake Mix', 'Box of cake mix', 'Product'),

-- OFFICE SUPPLIES: NOTEBOOKS
(1134, 94, 'College-Ruled Notebook', 'One college-ruled spiral notebook', 'Product'),
(1135, 94, 'Wide-Ruled Notebook', 'One wide-ruled spiral notebook', 'Product'),
(1136, 94, 'Composition Notebook', 'One composition notebook', 'Product'),

-- OFFICE SUPPLIES: WRITING UTENSILS
(1137, 95, 'Ballpoint Pens', 'Package of black ballpoint pens', 'Product'),
(1138, 95, 'Mechanical Pencils', 'Package of mechanical pencils', 'Product'),
(1139, 95, 'Highlighter Set', 'Set of assorted highlighters', 'Product'),
(1140, 95, 'Permanent Markers', 'Package of permanent markers', 'Product'),

-- HARDWARE: ELECTRIC
(1141, 98, 'Extension Cord', 'Indoor electrical extension cord', 'Product'),
(1142, 98, 'Power Strip', 'Six-outlet electrical power strip', 'Product'),
(1143, 98, 'LED Light Bulbs', 'Package of LED light bulbs', 'Product'),

-- HARDWARE: GAS-POWERED
(1144, 99, 'Gas Lawn Mower', 'Gas-powered push lawn mower', 'Product'),
(1145, 99, 'Gas Chainsaw', 'Gas-powered chainsaw', 'Product'),

-- HARDWARE: TOOLS
(1146, 100, 'Hammer', 'Standard claw hammer', 'Product'),
(1147, 100, 'Screwdriver Set', 'Set of assorted screwdrivers', 'Product'),
(1148, 100, 'Cordless Drill', 'Cordless electric power drill', 'Product'),
(1149, 100, 'Adjustable Wrench', 'Adjustable hand wrench', 'Product'),

-- HARDWARE: WOOD
(1150, 101, 'Plywood Sheet', 'Standard plywood sheet', 'Product'),
(1151, 101, 'Pine Board', 'Standard pine lumber board', 'Product'),

-- HARDWARE: FASTENERS
(1152, 102, 'Wood Screws', 'Box of assorted wood screws', 'Product'),
(1153, 102, 'Nails', 'Box of common construction nails', 'Product'),
(1154, 102, 'Machine Bolts', 'Package of machine bolts', 'Product');



-- 5. STORE ITEMS / PRICES

INSERT INTO storeitem
(StoreID, ItemID, Price, StockStatus, ProductRating)
VALUES


-- MOSCOW MARKET (STORE 1)


(1, 1001, 3.69, 'In Stock', 4.5),
(1, 1002, 4.99, 'In Stock', 4.2),
(1, 1005, 4.89, 'In Stock', 4.6),
(1, 1008, 2.49, 'In Stock', 4.4),
(1, 1009, 2.99, 'In Stock', 4.3),
(1, 1012, 2.49, 'In Stock', 4.6),
(1, 1013, 0.79, 'In Stock', 4.5),
(1, 1018, 5.99, 'In Stock', 4.4),
(1, 1020, 5.49, 'Limited', 4.5),
(1, 1030, 3.49, 'In Stock', 4.3),
(1, 1032, 4.29, 'In Stock', 4.4),
(1, 1118, 1.49, 'In Stock', 4.2),
(1, 1121, 1.79, 'In Stock', 4.3),
(1, 1126, 4.29, 'In Stock', 4.4),
(1, 1129, 8.99, 'In Stock', 4.5),
(1, 1104, 3.99, 'In Stock', 4.5),
(1, 1109, 3.49, 'In Stock', 4.2),
(1, 1112, 6.49, 'In Stock', 4.4),
(1, 1016, 14.99, 'In Stock', 4.5),
(1, 1017, 11.99, 'Limited', 4.3),
(1, 1029, 3.99, 'In Stock', 4.6),
(1, 1106, 4.99, 'In Stock', 4.4),
(1, 1113, 5.99, 'In Stock', 4.5),
(1, 1120, 1.79, 'In Stock', 4.4),
(1, 1132, 3.49, 'In Stock', 4.5),
(1, 1133, 3.79, 'In Stock', 4.4),


-- MOSCOW FRESH (STORE 2)


(2, 1001, 3.19, 'In Stock', 4.6),
(2, 1003, 4.29, 'In Stock', 4.4),
(2, 1004, 3.29, 'In Stock', 4.5),
(2, 1005, 4.59, 'In Stock', 4.5),
(2, 1006, 4.99, 'In Stock', 4.4),
(2, 1008, 1.99, 'In Stock', 4.5),
(2, 1010, 2.29, 'In Stock', 4.6),
(2, 1011, 1.49, 'In Stock', 4.4),
(2, 1012, 1.99, 'In Stock', 4.6),
(2, 1014, 3.49, 'In Stock', 4.7),
(2, 1018, 5.49, 'In Stock', 4.4),
(2, 1020, 4.99, 'In Stock', 4.6),
(2, 1030, 2.99, 'In Stock', 4.3),
(2, 1033, 4.49, 'Limited', 4.5),
(2, 1119, 1.39, 'In Stock', 4.2),
(2, 1122, 1.69, 'In Stock', 4.3),
(2, 1127, 4.79, 'In Stock', 4.4),
(2, 1129, 9.49, 'In Stock', 4.6),
(2, 1105, 4.49, 'In Stock', 4.5),
(2, 1114, 5.99, 'In Stock', 4.4),
(2, 1022, 5.99, 'In Stock', 4.3),
(2, 1024, 9.99, 'Limited', 4.2),
(2, 1025, 13.99, 'In Stock', 4.5),
(2, 1026, 5.49, 'In Stock', 4.4),
(2, 1027, 6.99, 'In Stock', 4.3),
(2, 1125, 2.49, 'In Stock', 4.1),
(2, 1107, 5.49, 'In Stock', 4.3),
(2, 1115, 6.49, 'In Stock', 4.5),



-- PULLMAN MARKET (STORE 3)


(3, 1001, 3.79, 'In Stock', 4.3),
(3, 1002, 5.29, 'In Stock', 4.2),
(3, 1005, 5.19, 'In Stock', 4.4),
(3, 1008, 2.29, 'In Stock', 4.3),
(3, 1009, 2.79, 'In Stock', 4.4),
(3, 1012, 2.29, 'In Stock', 4.5),
(3, 1013, 0.69, 'In Stock', 4.6),
(3, 1015, 1.99, 'In Stock', 4.4),
(3, 1019, 9.49, 'Limited', 4.3),
(3, 1020, 5.79, 'In Stock', 4.5),
(3, 1023, 5.99, 'In Stock', 4.2),
(3, 1031, 3.79, 'In Stock', 4.4),
(3, 1118, 1.69, 'In Stock', 4.3),
(3, 1121, 1.99, 'In Stock', 4.4),
(3, 1126, 4.49, 'In Stock', 4.5),
(3, 1129, 9.99, 'In Stock', 4.6),
(3, 1104, 4.29, 'In Stock', 4.4),
(3, 1110, 4.49, 'In Stock', 4.3),
(3, 1016, 15.49, 'In Stock', 4.6),
(3, 1017, 12.49, 'In Stock', 4.4),
(3, 1029, 4.29, 'In Stock', 4.7),
(3, 1108, 6.99, 'Limited', 4.2),
(3, 1117, 4.99, 'In Stock', 4.3),
(3, 1120, 1.89, 'In Stock', 4.5),
(3, 1125, 2.69, 'In Stock', 4.2),
(3, 1132, 3.69, 'In Stock', 4.6),
(3, 1133, 3.99, 'In Stock', 4.5),


-- PULLMAN FOODS (STORE 4)


(4, 1001, 3.29, 'In Stock', 4.5),
(4, 1003, 4.49, 'In Stock', 4.3),
(4, 1004, 3.09, 'In Stock', 4.5),
(4, 1005, 4.79, 'In Stock', 4.4),
(4, 1007, 5.49, 'In Stock', 4.3),
(4, 1008, 1.79, 'In Stock', 4.5),
(4, 1009, 2.49, 'In Stock', 4.4),
(4, 1011, 1.29, 'In Stock', 4.5),
(4, 1013, 0.59, 'In Stock', 4.7),
(4, 1014, 3.99, 'Limited', 4.5),
(4, 1018, 5.79, 'In Stock', 4.4),
(4, 1020, 5.29, 'In Stock', 4.5),
(4, 1030, 3.29, 'In Stock', 4.4),
(4, 1032, 3.99, 'In Stock', 4.3),
(4, 1119, 1.49, 'In Stock', 4.3),
(4, 1122, 1.89, 'In Stock', 4.4),
(4, 1128, 4.99, 'In Stock', 4.5),
(4, 1130, 6.99, 'In Stock', 4.3),
(4, 1104, 3.79, 'In Stock', 4.4),
(4, 1116, 4.99, 'In Stock', 4.3),
(4, 1022, 6.29, 'In Stock', 4.4),
(4, 1024, 10.49, 'Limited', 4.3),
(4, 1025, 14.49, 'In Stock', 4.6),
(4, 1026, 5.79, 'In Stock', 4.5),
(4, 1027, 7.29, 'In Stock', 4.4),
(4, 1125, 2.39, 'In Stock', 4.2),


-- LEWISTON MARKET (STORE 5)


(5, 1001, 3.59, 'In Stock', 4.4),
(5, 1002, 5.49, 'In Stock', 4.2),
(5, 1005, 4.99, 'Limited', 4.5),
(5, 1008, 2.19, 'In Stock', 4.4),
(5, 1010, 2.49, 'In Stock', 4.5),
(5, 1012, 2.19, 'In Stock', 4.6),
(5, 1013, 0.75, 'In Stock', 4.5),
(5, 1015, 2.19, 'In Stock', 4.3),
(5, 1018, 6.29, 'In Stock', 4.4),
(5, 1021, 4.99, 'In Stock', 4.5),
(5, 1030, 3.39, 'In Stock', 4.4),
(5, 1033, 4.29, 'In Stock', 4.3),
(5, 1118, 1.59, 'In Stock', 4.3),
(5, 1123, 1.89, 'In Stock', 4.4),
(5, 1126, 4.59, 'In Stock', 4.5),
(5, 1129, 9.29, 'In Stock', 4.4),
(5, 1105, 4.29, 'In Stock', 4.5),
(5, 1111, 5.49, 'In Stock', 4.3),
(5, 1029, 3.79, 'In Stock', 4.4),
(5, 1120, 1.69, 'In Stock', 4.3),
(5, 1132, 3.39, 'In Stock', 4.4),
(5, 1133, 3.69, 'Limited', 4.2),


-- LEWISTON FRESH (STORE 6)


(6, 1001, 3.09, 'In Stock', 4.7),
(6, 1003, 4.19, 'In Stock', 4.5),
(6, 1004, 2.99, 'In Stock', 4.6),
(6, 1006, 4.79, 'In Stock', 4.5),
(6, 1008, 1.89, 'In Stock', 4.5),
(6, 1009, 2.29, 'In Stock', 4.6),
(6, 1011, 1.19, 'In Stock', 4.6),
(6, 1012, 1.89, 'In Stock', 4.7),
(6, 1013, 0.55, 'In Stock', 4.8),
(6, 1014, 3.29, 'In Stock', 4.6),
(6, 1018, 5.29, 'In Stock', 4.6),
(6, 1020, 4.79, 'In Stock', 4.7),
(6, 1030, 2.89, 'In Stock', 4.5),
(6, 1032, 3.79, 'In Stock', 4.4),
(6, 1118, 1.29, 'In Stock', 4.4),
(6, 1121, 1.59, 'In Stock', 4.5),
(6, 1127, 4.49, 'In Stock', 4.5),
(6, 1129, 8.49, 'In Stock', 4.6),
(6, 1104, 3.49, 'In Stock', 4.5),
(6, 1112, 5.99, 'In Stock', 4.5),
(6, 1022, 5.79, 'In Stock', 4.3),
(6, 1026, 5.29, 'In Stock', 4.4),
(6, 1027, 6.79, 'Limited', 4.2),
(6, 1120, 1.89, 'In Stock', 4.4),


-- MOSCOW WALMART (STORE 7)


-- Grocery
(7, 1001, 3.18, 'In Stock', 4.5),
(7, 1002, 3.98, 'In Stock', 4.3),
(7, 1005, 3.98, 'In Stock', 4.5),
(7, 1008, 2.48, 'In Stock', 4.4),
(7, 1012, 1.98, 'In Stock', 4.6),
(7, 1013, 0.58, 'In Stock', 4.6),
(7, 1018, 5.47, 'In Stock', 4.4),
(7, 1020, 4.48, 'In Stock', 4.5),
(7, 1030, 2.48, 'In Stock', 4.3),
(7, 1118, 0.98, 'In Stock', 4.4),
(7, 1121, 1.28, 'In Stock', 4.3),
(7, 1126, 3.48, 'In Stock', 4.5),
(7, 1129, 6.98, 'In Stock', 4.5),
(7, 1120, 1.99, 'In Stock', 4.3),
(7, 1125, 2.49, 'In Stock', 4.2),
(7, 1132, 3.49, 'In Stock', 4.4),
(7, 1133, 3.79, 'In Stock', 4.3),
(7, 1135, 3.99, 'In Stock', 4.4),
(7, 1136, 4.49, 'In Stock', 4.3),
(7, 1138, 3.49, 'In Stock', 4.4),
(7, 1139, 5.99, 'In Stock', 4.5),
(7, 1140, 4.99, 'In Stock', 4.3),

-- Clothing
(7, 1036, 6.98, 'In Stock', 4.2),
(7, 1037, 9.98, 'In Stock', 4.3),
(7, 1040, 19.98, 'In Stock', 4.4),
(7, 1042, 12.98, 'In Stock', 4.3),
(7, 1052, 39.98, 'In Stock', 4.2),
(7, 1058, 12.98, 'In Stock', 4.4),
(7, 1060, 7.98, 'In Stock', 4.5),
(7, 1068, 9.98, 'In Stock', 4.3),
(7, 1035, 24.99, 'In Stock', 4.4),
(7, 1038, 14.99, 'In Stock', 4.3),
(7, 1039, 17.99, 'In Stock', 4.4),
(7, 1041, 29.99, 'In Stock', 4.5),
(7, 1043, 19.99, 'In Stock', 4.3),
(7, 1045, 24.99, 'In Stock', 4.4),
(7, 1046, 27.99, 'Limited', 4.2),
(7, 1047, 27.99, 'In Stock', 4.3),
(7, 1048, 49.99, 'Limited', 4.4),
(7, 1049, 79.99, 'Limited', 4.5),
(7, 1051, 39.99, 'In Stock', 4.3),
(7, 1053, 89.99, 'Limited', 4.6),
(7, 1054, 44.99, 'In Stock', 4.4),
(7, 1055, 34.99, 'In Stock', 4.3),
(7, 1057, 39.99, 'In Stock', 4.5),
(7, 1059, 29.99, 'In Stock', 4.4),

-- Accessories
(7, 1061, 9.99, 'In Stock', 4.2),
(7, 1062, 6.99, 'In Stock', 4.4),
(7, 1063, 5.99, 'In Stock', 4.3),
(7, 1064, 19.99, 'Limited', 4.4),
(7, 1065, 14.99, 'In Stock', 4.2),
(7, 1066, 16.99, 'In Stock', 4.5),
(7, 1067, 12.99, 'Limited', 4.3),
(7, 1069, 5.99, 'In Stock', 4.2),
(7, 1070, 4.99, 'In Stock', 4.3),


-- Home
(7, 1071, 89.98, 'In Stock', 4.2),
(7, 1073, 69.98, 'In Stock', 4.4),
(7, 1074, 19.98, 'In Stock', 4.3),
(7, 1076, 128.00, 'In Stock', 4.4),
(7, 1082, 59.98, 'In Stock', 4.2),
(7, 1084, 49.98, 'In Stock', 4.3),
(7, 1072, 89.99, 'In Stock', 4.4),
(7, 1077, 329.99, 'In Stock', 4.5),
(7, 1080, 399.99, 'Limited', 4.3),
(7, 1081, 549.99, 'Limited', 4.4),
(7, 1083, 179.99, 'In Stock', 4.3),
(7, 1085, 59.99, 'In Stock', 4.2),
(7, 1086, 199.99, 'Limited', 4.3),
(7, 1087, 249.99, 'Limited', 4.4),

-- Entertainment
(7, 1094, 12.98, 'In Stock', 4.2),
(7, 1096, 9.98, 'In Stock', 4.5),
(7, 1099, 19.98, 'In Stock', 4.4),
(7, 1102, 29.98, 'In Stock', 4.3),
(7, 1088, 24.99, 'In Stock', 4.5),
(7, 1089, 12.99, 'Limited', 4.2),
(7, 1090, 14.99, 'In Stock', 4.4),
(7, 1091, 19.99, 'Limited', 4.3),
(7, 1092, 16.99, 'In Stock', 4.4),
(7, 1093, 12.99, 'In Stock', 4.3),
(7, 1095, 14.99, 'In Stock', 4.4),
(7, 1097, 18.99, 'In Stock', 4.5),
(7, 1098, 21.99, 'In Stock', 4.4),
(7, 1101, 14.99, 'In Stock', 4.3),
(7, 1103, 59.99, 'Limited', 4.5),

-- Medicine
(7, 1104, 2.98, 'In Stock', 4.5),
(7, 1109, 3.48, 'In Stock', 4.4),
(7, 1112, 4.98, 'In Stock', 4.5),
(7, 1114, 4.48, 'In Stock', 4.5),
(7, 1116, 3.98, 'In Stock', 4.4),
(7, 1106, 4.79, 'In Stock', 4.3),
(7, 1107, 5.29, 'In Stock', 4.2),
(7, 1108, 6.49, 'In Stock', 4.4),
(7, 1113, 5.79, 'In Stock', 4.5),
(7, 1115, 6.29, 'In Stock', 4.5),
(7, 1117, 4.79, 'In Stock', 4.3),


-- MOSCOW WINCO FOODS (STORE 8)


(8, 1001, 2.98, 'In Stock', 4.7),
(8, 1002, 3.78, 'In Stock', 4.4),
(8, 1003, 3.68, 'In Stock', 4.5),
(8, 1004, 2.78, 'In Stock', 4.7),
(8, 1005, 3.98, 'In Stock', 4.6),
(8, 1006, 3.89, 'In Stock', 4.5),
(8, 1008, 1.38, 'In Stock', 4.6),
(8, 1009, 1.78, 'In Stock', 4.6),
(8, 1010, 1.68, 'In Stock', 4.5),
(8, 1012, 1.48, 'In Stock', 4.7),
(8, 1013, 0.48, 'In Stock', 4.8),
(8, 1015, 1.29, 'In Stock', 4.6),
(8, 1018, 4.98, 'In Stock', 4.6),
(8, 1020, 4.18, 'In Stock', 4.7),
(8, 1023, 4.98, 'In Stock', 4.4),
(8, 1030, 1.98, 'In Stock', 4.6),
(8, 1032, 3.48, 'In Stock', 4.5),
(8, 1118, 0.88, 'In Stock', 4.5),
(8, 1121, 1.18, 'In Stock', 4.4),
(8, 1126, 2.98, 'In Stock', 4.6),
(8, 1129, 6.48, 'In Stock', 4.7),
(8, 1131, 1.98, 'In Stock', 4.5),
(8, 1124, 2.48, 'In Stock', 4.3),
(8, 1104, 2.48, 'In Stock', 4.5),
(8, 1109, 2.98, 'In Stock', 4.4),
(8, 1112, 4.48, 'In Stock', 4.5),
(8, 1120, 1.49, 'In Stock', 4.5),
(8, 1125, 1.99, 'In Stock', 4.2),
(8, 1113, 5.49, 'In Stock', 4.4),


-- MOSCOW SAFEWAY (STORE 9)


(9, 1001, 3.99, 'In Stock', 4.4),
(9, 1002, 5.49, 'In Stock', 4.3),
(9, 1004, 3.79, 'In Stock', 4.5),
(9, 1005, 5.49, 'In Stock', 4.5),
(9, 1007, 5.99, 'In Stock', 4.4),
(9, 1008, 2.49, 'In Stock', 4.3),
(9, 1009, 2.99, 'In Stock', 4.5),
(9, 1010, 2.99, 'In Stock', 4.6),
(9, 1012, 2.49, 'In Stock', 4.6),
(9, 1013, 0.69, 'In Stock', 4.6),
(9, 1014, 4.49, 'Limited', 4.5),
(9, 1018, 6.99, 'In Stock', 4.5),
(9, 1020, 6.49, 'In Stock', 4.5),
(9, 1030, 3.99, 'In Stock', 4.4),
(9, 1033, 5.49, 'In Stock', 4.5),
(9, 1118, 1.79, 'In Stock', 4.4),
(9, 1122, 2.29, 'In Stock', 4.5),
(9, 1127, 5.49, 'In Stock', 4.6),
(9, 1129, 10.99, 'In Stock', 4.5),
(9, 1104, 4.99, 'In Stock', 4.5),
(9, 1112, 6.99, 'In Stock', 4.5),
(9, 1120, 1.99, 'In Stock', 4.4),
(9, 1125, 2.79, 'Limited', 4.1),
(9, 1115, 6.99, 'In Stock', 4.5),



-- MOSCOW TARGET (STORE 10)


-- Grocery
(10, 1001, 3.49, 'In Stock', 4.4),
(10, 1002, 4.49, 'In Stock', 4.4),
(10, 1005, 4.49, 'In Stock', 4.5),
(10, 1008, 2.49, 'In Stock', 4.3),
(10, 1012, 2.29, 'In Stock', 4.5),
(10, 1013, 0.69, 'In Stock', 4.5),
(10, 1018, 6.49, 'In Stock', 4.4),
(10, 1020, 5.49, 'In Stock', 4.5),
(10, 1030, 3.49, 'In Stock', 4.4),
(10, 1118, 1.29, 'In Stock', 4.4),
(10, 1121, 1.69, 'In Stock', 4.4),
(10, 1126, 3.99, 'In Stock', 4.5),
(10, 1129, 8.49, 'In Stock', 4.5),

-- Clothing
(10, 1034, 24.99, 'In Stock', 4.3),
(10, 1036, 8.00, 'In Stock', 4.5),
(10, 1037, 12.00, 'In Stock', 4.4),
(10, 1040, 24.99, 'In Stock', 4.4),
(10, 1044, 24.99, 'In Stock', 4.3),
(10, 1050, 29.99, 'In Stock', 4.4),
(10, 1056, 19.99, 'In Stock', 4.5),
(10, 1058, 16.99, 'In Stock', 4.4),
(10, 1060, 8.99, 'In Stock', 4.5),
(10, 1068, 14.99, 'In Stock', 4.4),
(10, 1035, 27.99, 'In Stock', 4.5),
(10, 1038, 16.99, 'In Stock', 4.4),
(10, 1039, 18.99, 'In Stock', 4.4),
(10, 1041, 34.99, 'In Stock', 4.5),
(10, 1043, 22.99, 'In Stock', 4.4),
(10, 1045, 27.99, 'In Stock', 4.3),
(10, 1046, 29.99, 'Limited', 4.3),
(10, 1047, 29.99, 'In Stock', 4.4),
(10, 1048, 54.99, 'Limited', 4.5),
(10, 1049, 89.99, 'Limited', 4.6),
(10, 1051, 44.99, 'In Stock', 4.4),
(10, 1053, 99.99, 'Limited', 4.5),
(10, 1054, 49.99, 'In Stock', 4.4),
(10, 1055, 39.99, 'In Stock', 4.3),
(10, 1057, 44.99, 'In Stock', 4.5),
(10, 1059, 32.99, 'In Stock', 4.4),
(10, 1061, 11.99, 'In Stock', 4.3),
(10, 1062, 7.99, 'In Stock', 4.4),
(10, 1063, 6.99, 'In Stock', 4.3),
(10, 1064, 24.99, 'Limited', 4.5),
(10, 1065, 17.99, 'In Stock', 4.3),
(10, 1066, 19.99, 'In Stock', 4.5),
(10, 1067, 14.99, 'Limited', 4.4),
(10, 1069, 6.99, 'In Stock', 4.3),
(10, 1070, 5.99, 'In Stock', 4.4),

-- Home
(10, 1071, 99.99, 'In Stock', 4.3),
(10, 1073, 79.99, 'In Stock', 4.4),
(10, 1074, 24.99, 'In Stock', 4.5),
(10, 1075, 34.99, 'In Stock', 4.4),
(10, 1076, 179.99, 'In Stock', 4.5),
(10, 1082, 79.99, 'In Stock', 4.3),
(10, 1084, 69.99, 'In Stock', 4.4),
(10, 1134, 3.49, 'In Stock', 4.5),
(10, 1137, 2.99, 'In Stock', 4.4),
(10, 1072, 99.99, 'In Stock', 4.5),
(10, 1077, 349.99, 'In Stock', 4.6),
(10, 1080, 449.99, 'Limited', 4.4),
(10, 1081, 599.99, 'Limited', 4.5),
(10, 1083, 199.99, 'In Stock', 4.4),
(10, 1085, 69.99, 'In Stock', 4.3),
(10, 1086, 229.99, 'Limited', 4.4),
(10, 1087, 279.99, 'Limited', 4.5),
(10, 1095, 16.99, 'In Stock', 4.4),
(10, 1097, 19.99, 'In Stock', 4.5),
(10, 1098, 23.99, 'In Stock', 4.4),
(10, 1101, 16.99, 'In Stock', 4.4),

-- Entertainment
(10, 1094, 14.99, 'In Stock', 4.3),
(10, 1096, 12.99, 'In Stock', 4.5),
(10, 1099, 24.99, 'In Stock', 4.5),
(10, 1100, 19.99, 'In Stock', 4.5),
(10, 1103, 19.99, 'In Stock', 4.3),

-- Medicine
(10, 1104, 3.49, 'In Stock', 4.5),
(10, 1109, 3.99, 'In Stock', 4.4),
(10, 1112, 5.99, 'In Stock', 4.5),
(10, 1114, 5.49, 'In Stock', 4.5),
(10, 1116, 4.99, 'In Stock', 4.4),
(10, 1106, 5.29, 'In Stock', 4.4),
(10, 1108, 6.99, 'In Stock', 4.3),
(10, 1113, 6.29, 'In Stock', 4.5),
(10, 1115, 6.79, 'In Stock', 4.5),
(10, 1117, 5.29, 'In Stock', 4.4),
(10, 1135, 4.49, 'In Stock', 4.5),
(10, 1136, 4.99, 'In Stock', 4.4),
(10, 1138, 3.99, 'In Stock', 4.4),
(10, 1139, 6.49, 'In Stock', 4.5),
(10, 1140, 5.49, 'In Stock', 4.4),


-- PULLMAN WALMART (STORE 11)


-- Grocery
(11, 1001, 3.18, 'In Stock', 4.5),
(11, 1002, 3.98, 'In Stock', 4.4),
(11, 1005, 3.98, 'In Stock', 4.5),
(11, 1008, 2.48, 'In Stock', 4.4),
(11, 1012, 1.98, 'In Stock', 4.6),
(11, 1013, 0.58, 'In Stock', 4.6),
(11, 1018, 5.47, 'In Stock', 4.4),
(11, 1020, 4.48, 'In Stock', 4.5),
(11, 1030, 2.48, 'In Stock', 4.4),
(11, 1118, 0.98, 'In Stock', 4.4),
(11, 1121, 1.28, 'In Stock', 4.4),
(11, 1126, 3.48, 'In Stock', 4.5),
(11, 1129, 6.98, 'In Stock', 4.5),


-- Clothing
(11, 1036, 6.98, 'In Stock', 4.3),
(11, 1037, 9.98, 'In Stock', 4.3),
(11, 1040, 19.98, 'In Stock', 4.4),
(11, 1042, 12.98, 'In Stock', 4.4),
(11, 1052, 39.98, 'Limited', 4.2),
(11, 1058, 12.98, 'In Stock', 4.4),
(11, 1060, 7.98, 'In Stock', 4.5),
(11, 1068, 9.98, 'In Stock', 4.3),
(11, 1035, 24.99, 'In Stock', 4.3),
(11, 1038, 14.49, 'In Stock', 4.2),
(11, 1039, 16.99, 'In Stock', 4.3),
(11, 1041, 28.99, 'In Stock', 4.4),
(11, 1043, 18.99, 'In Stock', 4.3),
(11, 1045, 23.99, 'In Stock', 4.2),
(11, 1051, 37.99, 'Limited', 4.3),
(11, 1053, 84.99, 'Limited', 4.4),
(11, 1055, 32.99, 'In Stock', 4.2),
(11, 1057, 37.99, 'In Stock', 4.4),
(11, 1059, 27.99, 'In Stock', 4.3),
(11, 1061, 9.49, 'In Stock', 4.2),
(11, 1062, 6.49, 'In Stock', 4.3),
(11, 1063, 5.49, 'In Stock', 4.2),
(11, 1064, 18.99, 'Limited', 4.3),
(11, 1065, 13.99, 'In Stock', 4.2),
(11, 1066, 15.99, 'In Stock', 4.4),
(11, 1069, 5.49, 'In Stock', 4.2),
(11, 1070, 4.49, 'In Stock', 4.3),

-- Home
(11, 1071, 89.98, 'In Stock', 4.3),
(11, 1073, 69.98, 'In Stock', 4.4),
(11, 1074, 19.98, 'In Stock', 4.4),
(11, 1076, 128.00, 'In Stock', 4.4),
(11, 1082, 59.98, 'In Stock', 4.3),
(11, 1084, 49.98, 'In Stock', 4.3),
(11, 1072, 94.99, 'Limited', 4.3),
(11, 1077, 339.99, 'In Stock', 4.5),
(11, 1080, 419.99, 'Limited', 4.3),
(11, 1081, 569.99, 'Limited', 4.4),
(11, 1083, 189.99, 'In Stock', 4.3),
(11, 1085, 64.99, 'In Stock', 4.2),
(11, 1086, 214.99, 'Limited', 4.3),
(11, 1087, 264.99, 'Limited', 4.4),
(11, 1088, 24.99, 'Limited', 4.4),
(11, 1089, 12.99, 'Limited', 4.2),
(11, 1090, 14.99, 'In Stock', 4.3),
(11, 1091, 19.99, 'Limited', 4.2),
(11, 1092, 16.99, 'In Stock', 4.3),
(11, 1093, 12.99, 'In Stock', 4.2),
(11, 1095, 14.49, 'In Stock', 4.3),
(11, 1097, 18.49, 'In Stock', 4.4),
(11, 1098, 20.99, 'In Stock', 4.3),
(11, 1101, 14.49, 'In Stock', 4.2),
(11, 1103, 57.99, 'Limited', 4.4),

-- Entertainment
(11, 1094, 12.98, 'In Stock', 4.3),
(11, 1096, 9.98, 'In Stock', 4.5),
(11, 1099, 19.98, 'In Stock', 4.4),
(11, 1102, 29.98, 'In Stock', 4.4),

-- Medicine
(11, 1104, 2.98, 'In Stock', 4.5),
(11, 1109, 3.48, 'In Stock', 4.4),
(11, 1112, 4.98, 'In Stock', 4.5),
(11, 1114, 4.48, 'In Stock', 4.5),
(11, 1116, 3.98, 'In Stock', 4.4),
(11, 1106, 4.99, 'In Stock', 4.3),
(11, 1107, 5.49, 'In Stock', 4.2),
(11, 1108, 6.79, 'In Stock', 4.3),
(11, 1113, 5.99, 'In Stock', 4.4),
(11, 1115, 6.49, 'In Stock', 4.4),
(11, 1117, 4.99, 'In Stock', 4.3),
(11, 1135, 3.99, 'In Stock', 4.3),
(11, 1136, 4.49, 'In Stock', 4.2),
(11, 1138, 3.49, 'In Stock', 4.3),
(11, 1139, 5.99, 'In Stock', 4.4),
(11, 1140, 4.99, 'In Stock', 4.3),


-- HOME DEPOT (STORE 12)


(12, 1072, 109.99, 'In Stock', 4.4),

-- Gardening equipment
(12, 1078, 249.00, 'In Stock', 4.3),
(12, 1079, 119.00, 'In Stock', 4.4),

-- Electrical supplies
(12, 1141, 19.98, 'In Stock', 4.5),
(12, 1142, 24.98, 'In Stock', 4.5),
(12, 1143, 12.98, 'In Stock', 4.6),

-- Gas-powered equipment
(12, 1144, 329.00, 'In Stock', 4.3),
(12, 1145, 199.00, 'Limited', 4.2),

-- Tools
(12, 1146, 14.98, 'In Stock', 4.6),
(12, 1147, 19.98, 'In Stock', 4.5),
(12, 1148, 89.98, 'In Stock', 4.6),
(12, 1149, 16.98, 'In Stock', 4.5),

-- Wood
(12, 1150, 39.98, 'In Stock', 4.4),
(12, 1151, 8.98, 'In Stock', 4.5),

-- Fasteners
(12, 1152, 5.98, 'In Stock', 4.6),
(12, 1153, 4.98, 'In Stock', 4.5),
(12, 1154, 7.98, 'In Stock', 4.4);

-- Hard code an admin account with UID 1 (credentials: (admin@smartbase, adminaccount)
INSERT INTO `users` 
(`UID`, `FName`, `LName`, `Email`, `Password`, `CreateTime`) 
VALUES
(1, 'admin', 'admin', 'admin@smartbase', '$argon2id$v=19$m=65536,t=4,p=1$SDY2YnhxQ0lKVXg2L3JhYQ$J5f9Wrx9mRyeJFZp0cssMxjJ55ccrbLAs7ChhWJqiUU', '2026-12-09 14:04:25');
