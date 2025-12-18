USE canifa_db;
-- Tạo bảng products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    description TEXT,
    price INT,
    category VARCHAR(50),
    image_url VARCHAR(255),
    stock INT,
    season VARCHAR(50)
);

-- Thêm nhiều sản phẩm mẫu (Pickleball, Sản phẩm mới, Nam, Nữ, Bé trai, Bé gái...)
INSERT INTO products (name, description, price, category, image_url, stock, season) VALUES
('Vợt Pickleball Pro', 'Vợt carbon nhẹ, cân bằng tốt', 899000, 'pickleball', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Bộ bóng Pickleball cao cấp', 'Bóng nhựa đặc chủng, độ nảy chuẩn', 129000, 'pickleball', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Áo thun Pickleball Unisex', 'Thấm hút mồ hôi, in logo thể thao', 259000, 'pickleball', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Áo khoác mới 2025', 'Chống gió, nhẹ', 599000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Giày sneaker mới', 'Streetwear', 499000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Quần ống rộng mới', 'Form đẹp', 399000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Váy liền mới', 'Họa tiết thời thượng', 299000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Túi xách mini mới', 'Phối mọi outfit', 199000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Mũ bucket mới', 'Chống nắng, trendy', 129000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Giày dép lê mới', 'Đi biển, đi chơi', 159000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Thắt lưng da mới', 'Nam & nữ', 249000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Tất cổ cao mới', 'In họa tiết độc', 49000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Áo khoác gió unisex', 'Nhẹ, chống gió', 299000, 'new', 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 100, 'summer'),
('Áo thun nữ basic', 'Chất liệu cotton 100%, co giãn tốt', 199000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Quần jogger nam', 'Form rộng, thoải mái vận động', 349000, 'nam', 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png', 100, 'summer'),
('Đầm bé gái hoa', 'Dễ thương, thoáng mát', 249000, 'be-gai', 'https://cdn-icons-png.flaticon.com/512/921/921347.png', 100, 'summer'),
('Áo sơ mi nam caro', 'Phong cách trẻ trung, lịch lãm', 299000, 'nam', 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png', 100, 'summer'),
('Áo len mùa đông nữ', 'Chất len mềm, giữ ấm tốt', 459000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Chân váy công sở', 'Form ôm, lịch sự', 299000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Áo khoác dạ nữ', 'Thanh lịch, sang trọng', 699000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Đồ bộ ngủ nữ', 'Mềm mại, dễ chịu', 199000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Áo crop top nữ', 'Thời thượng, trẻ trung', 179000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Quần baggy nữ', 'Form rộng, thoải mái', 349000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Áo hai dây nữ', 'Mùa hè mát mẻ', 149000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Váy maxi nữ', 'Dài, bay nhẹ', 399000, 'nu', 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png', 100, 'summer'),
('Áo len nam cổ lọ', 'Giữ ấm, lịch lãm', 399000, 'nam', 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png', 100, 'summer'),
('Quần tây nam', 'Công sở, đứng form', 499000, 'nam', 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png', 100, 'summer'),
('Áo khoác bomber nam', 'Phong cách streetwear', 599000, 'nam', 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png', 100, 'summer'),
('Đồ bộ mặc nhà nam', 'Thoải mái, cotton 100%', 249000, 'nam', 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png', 100, 'summer'),
('Áo polo nam', 'Thấm hút mồ hôi', 229000, 'nam', 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png', 100, 'summer'),
('Quần kaki nam', 'Form đứng, dễ phối', 349000, 'nam', NULL, 100, 'summer'),
('Áo ba lỗ nam', 'Thể thao, năng động', 99000, 'nam', NULL, 100, 'summer'),
('Áo sơ mi linen nam', 'Mát mẻ, thời thượng', 379000, 'nam', NULL, 100, 'summer');
