# FIREWALL

## Chương 1: Giới thiệu về Tường lửa (Firewall)

### 1. Khái niệm Tường lửa (Firewall)
- Là hệ thống dùng để kiểm soát lưu thông mạng giữa các vùng có chính sách an ninh khác nhau.
- Có thể là router, máy tính chạy phần mềm chuyên dụng, thiết bị phần cứng hoặc kết hợp nhiều thiết bị.
- Được đặt giữa mạng nội bộ và mạng bên ngoài (Internet) để bảo vệ nội bộ.

### 2. Mục tiêu thiết kế
- Kiểm soát lưu thông mạng qua các vùng an ninh khác nhau.
- Tất cả lưu thông đều phải đi qua Firewall.
- Chỉ cho phép lưu thông hợp lệ.
- Ngăn chặn truy cập trái phép.

### 3. Chức năng cơ bản
- Lọc gói tin: Kiểm tra và quyết định chấp nhận hay từ chối gói tin.
- NAT: Dịch địa chỉ mạng, che giấu IP nội bộ.
- Proxy: Phân tích gói tin ở mức ứng dụng.
- Ghi nhận đăng nhập: Giám sát, lưu trữ sự kiện.

### 4. Chức năng mở rộng
- Bộ nhớ đệm: Cache nội dung web để phản hồi nhanh.
- Lọc nội dung: Chặn website dựa trên URL, từ khóa.
- Phát hiện xâm nhập (IDS): Theo dõi hành vi kết nối bất thường.
- Cân bằng tải: Phân phối lưu lượng giữa nhiều thiết bị firewall.
- Hỗ trợ VPN: Thiết lập kết nối VPN an toàn (site-to-site, remote access).

### 5. Giới hạn của Firewall
- Không ngăn được tấn công không đi qua firewall (như WiFi, Dial-up).
- Không bảo vệ trước nguy cơ bên trong mạng.
- Không chống được virus hoặc kỹ thuật lừa đảo (social engineering).
- Chỉ hoạt động theo luật được thiết lập trước.

### 6. Phân loại Firewall
#### a. Tường lửa lọc gói tin
- Hoạt động ở tầng 3-4 OSI.
- Lọc theo IP, cổng, giao thức, giao diện.

#### b. Tường lửa đầy đủ trạng thái (Stateful)
- Có khả năng theo dõi trạng thái phiên kết nối.
- Phát hiện các hành vi bất thường (như cướp phiên TCP).

#### c. Tường lửa mức ứng dụng (Application-level)
- Còn gọi là proxy firewall.
- Phân tích và lọc theo ứng dụng cụ thể.
- An toàn cao nhưng tiêu tốn tài nguyên.

#### d. Cổng mạch (Circuit-level gateway)
- Thiết lập hai phiên TCP riêng biệt.
- Chuyển tiếp TCP mà không kiểm tra nội dung.

### 7. Kiến trúc Tường lửa
#### a. Dual-homed Host
- Một máy có hai giao diện mạng.
- Ngăn lưu thông giữa mạng ngoài và trong.
- Rẻ, dễ cấu hình nhưng dễ bị tấn công nếu bị xâm nhập.

#### b. Screened Host
- Máy Bastion Host trung gian giữa mạng ngoài và trong.
- Mọi lưu thông phải qua Bastion Host.
- Bảo vệ tốt nhưng nếu bị tấn công, mạng trong cũng bị ảnh hưởng.

#### c. Screened-subnet
- Có 2 router (ngoài và trong) + vùng mạng đệm (DMZ) chứa Bastion hosts.
- Cung cấp nhiều tầng bảo vệ.
- Phức tạp, chi phí cao, cấu hình khó.
### Trắc Nghiệm
🧠 Câu hỏi trắc nghiệm
1. Tường lửa là gì?
A. Một phần mềm diệt virus
B. Thiết bị kiểm soát lưu lượng mạng giữa các vùng an ninh khác nhau
C. Hệ điều hành mạng
D. Một loại router dùng để tăng tốc mạng
👉 Đáp án: B

2. Chức năng nào sau đây không phải là chức năng chính của tường lửa?
A. Lọc gói tin
B. Dịch địa chỉ mạng (NAT)
C. Cập nhật phần mềm tự động
D. Ứng dụng Proxy
👉 Đáp án: C

3. NAT trong firewall có tác dụng gì?
A. Tăng tốc độ truyền dữ liệu
B. Phân tích nội dung gói tin
C. Giấu địa chỉ IP nội bộ khỏi mạng bên ngoài
D. Phân phối tải truy cập
👉 Đáp án: C

4. Một hạn chế của tường lửa là gì?
A. Không lọc được gói tin
B. Không chống được tấn công từ bên ngoài
C. Không thể ngăn tấn công từ bên trong mạng
D. Không thể ghi log
👉 Đáp án: C

5. Tường lửa đầy đủ trạng thái khác gì so với tường lửa lọc gói tin?
A. Có khả năng theo dõi trạng thái phiên kết nối TCP
B. Không thể lọc gói tin
C. Chỉ hoạt động với HTTP
D. Không ghi nhận được log
👉 Đáp án: A

6. Tường lửa mức ứng dụng (Application-level) hoạt động như thế nào?
A. Chuyển tiếp gói tin mà không kiểm tra nội dung
B. Lọc gói tin dựa vào IP
C. Phân tích giao thức ứng dụng và chuyển tiếp sau khi xác thực
D. Chỉ chặn các tấn công DDoS
👉 Đáp án: C

7. Kiến trúc Screened-subnet firewall có điểm đặc biệt nào?
A. Chỉ dùng một router
B. Kết hợp hai tường lửa tạo vùng mạng đệm (DMZ)
C. Không cần Bastion Host
D. Cho phép kết nối trực tiếp từ Internet vào mạng nội bộ
👉 Đáp án: B

8. Chức năng nào sau đây thuộc chức năng mở rộng của firewall?
A. Lọc gói tin
B. NAT
C. Phát hiện xâm nhập
D. Proxy
👉 Đáp án: C

9. Trong kiến trúc Dual-homed host, chức năng định tuyến giữa các giao diện được xử lý thế nào?
A. Luôn bật để tăng hiệu năng
B. Vô hiệu hóa để ngăn lưu thông trực tiếp giữa 2 mạng
C. Tự động cấu hình
D. Chỉ cho phép TCP
👉 Đáp án: B

10. Lý do vì sao kiến trúc Screened-subnet an toàn hơn các kiến trúc khác?
A. Dễ cấu hình hơn
B. Rẻ hơn
C. Có nhiều tầng bảo vệ, tách biệt rõ ràng giữa các vùng mạng
D. Không cần proxy
👉 Đáp án: C

🔍 Câu hỏi trắc nghiệm nâng cao
1. Khi tường lửa sử dụng proxy ứng dụng, dữ liệu được xử lý như thế nào?
A. Truyền thẳng từ client đến server
B. Proxy chỉ định tuyến lại mà không kiểm tra
C. Dữ liệu được kiểm tra chi tiết theo từng giao thức ứng dụng trước khi chuyển tiếp
D. Proxy chỉ hoạt động ở tầng vật lý
👉 Đáp án: C

2. Giao diện nào của tường lửa thường kết nối với mạng nội bộ trong kiến trúc Screened-subnet?
A. DMZ interface
B. Public interface
C. Interior router interface
D. Bastion interface
👉 Đáp án: C

3. Trong mô hình Screened host, Bastion host có vai trò gì?
A. Thiết bị lọc virus
B. Máy chủ trung gian xử lý kết nối ra vào mạng nội bộ
C. Router phân phối DHCP
D. Máy lưu trữ backup
👉 Đáp án: B

4. Một trong những đặc điểm của tường lửa lọc gói là gì?
A. Hoạt động ở tầng 7
B. Phân tích sâu nội dung ứng dụng
C. Quyết định cho phép/gỡ bỏ gói tin dựa trên header IP và TCP/UDP
D. Phát hiện xâm nhập dựa trên hành vi
👉 Đáp án: C

5. Tường lửa không thể ngăn được loại tấn công nào sau đây?
A. Tấn công brute force
B. Tấn công từ máy nội bộ
C. Tấn công từ mạng bên ngoài qua HTTP
D. Tấn công DoS qua cổng 80
👉 Đáp án: B

6. Tại sao tường lửa mức ứng dụng tiêu tốn tài nguyên nhiều hơn?
A. Vì hoạt động dựa trên giao thức IP
B. Vì cần giải mã SSL
C. Vì phân tích và xử lý từng giao thức ứng dụng cụ thể
D. Vì lưu trữ toàn bộ lưu lượng mạng
👉 Đáp án: C

7. Câu nào sau đây đúng về cổng mạch (Circuit-level gateway)?
A. Phân tích nội dung ứng dụng
B. Không thiết lập kết nối TCP mới
C. Thiết lập hai phiên TCP và chuyển tiếp phân đoạn mà không kiểm tra nội dung
D. Chỉ hoạt động với giao thức UDP
👉 Đáp án: C

8. Ưu điểm của kiến trúc Screened host firewall là gì?
A. Có nhiều tầng bảo vệ
B. Không cần proxy
C. Máy trên Internet không thể kết nối trực tiếp với máy nội bộ
D. Tự động định tuyến thông minh
👉 Đáp án: C

9. Trong chức năng lọc nội dung, tường lửa có thể sử dụng tiêu chí nào?
A. Chỉ địa chỉ IP
B. URL, từ khóa, loại nội dung (video, file đính kèm...)
C. Dung lượng của gói tin
D. Cấu hình phần cứng thiết bị
👉 Đáp án: B

10. Vì sao firewall không thể ngăn được tấn công kiểu social engineering?
A. Vì tấn công này dùng giao thức mạng lạ
B. Vì nó không đi qua mạng
C. Vì nó khai thác yếu tố con người chứ không khai thác kỹ thuật mạng
D. Vì firewall không bật tính năng bảo mật
👉 Đáp án: C

## 🔥 Chương 2 – Hoạt động cơ bản của Tường lửa
### 1. Vai trò của tường lửa
- Điều khiển cho phép/ngăn chặn lưu lượng mạng dựa trên địa chỉ nguồn/đích.
- Lọc theo nội dung dữ liệu.
- Kiểm soát quyền truy cập tài nguyên nội bộ.
- Cổng kết nối VPN.
- Ghi log và báo cáo hoạt động mạng.

### 2. Chiến lược lắp đặt tường lửa
#### 🔰 1. Dual-homed Host Firewall
- 🧱 Mô hình đơn giản nhất
- ✅ Đặc điểm:
- Chỉ có 1 máy tính (Dual-homed host) có 2 cổng mạng:
  + Một nối với Internet
  + Một nối với mạng nội bộ
- Tắt chức năng định tuyến giữa hai cổng → ngăn lưu thông trực tiếp giữa trong và ngoài.

- 📌 Ví dụ thực tế:
- Giống như một cánh cổng kiểm soát duy nhất giữa nhà và đường phố, ai cũng phải qua đó để vào ra.

- ➕ Ưu điểm:
- Rẻ, dễ cài đặt

- Chỉ cần cấu hình một nơi

- ➖ Nhược điểm:
- Một điểm bảo vệ duy nhất, nếu bị tấn công thì cả mạng nội bộ bị nguy hiểm

- Không có phân vùng DMZ
#### 🔰 2. Screened Host Firewall
- 🛡️ Bảo mật trung bình
- ✅ Đặc điểm:
- Gồm 1 router firewall và 1 Bastion host (máy chủ trung gian)
- Mọi kết nối từ Internet phải đi qua Bastion host trước khi vào mạng nội bộ
- Bastion host cung cấp dịch vụ như web, mail...

- 📌 Ví dụ thực tế:
- Giống như có một chốt an ninh ở ngoài cổng, mọi người đều phải ghé vào đây trước, không được đi sâu vào trong nhà.

- ➕ Ưu điểm:
- Chặn truy cập trực tiếp vào mạng nội bộ

- Dễ kiểm soát dịch vụ bên ngoài

- ➖ Nhược điểm:
- Vẫn chỉ có 1 lớp tường lửa chính

- Nếu Bastion host bị tấn công → nguy cơ cao với mạng nội bộ
#### 🔰 3. Screened-subnet
- 🏰 Mô hình bảo mật cao nhất

- ✅ Đặc điểm:
- Gồm 2 tường lửa (hoặc router):
- Exterior firewall/router: giữa Internet và DMZ
- Interior firewall/router: giữa DMZ và mạng nội bộ
- DMZ chứa nhiều Bastion host phục vụ dịch vụ công cộng.

- 📌 Ví dụ thực tế:
- Giống như nhà có 2 lớp cổng bảo vệ: một cổng ngoài cho khách ghé (DMZ), một cổng trong giữ an toàn cho cả gia đình.

- ➕ Ưu điểm:
- 2 lớp bảo vệ: nếu lớp ngoài bị tấn công, lớp trong vẫn còn an toàn
- Có thể thiết kế nhiều vùng an ninh với mức bảo vệ khác nhau

- Lý tưởng cho hệ thống có nhiều dịch vụ web/mail

- ➖ Nhược điểm:
- Phức tạp, tốn chi phí

- Cần người cấu hình có kinh nghiệm

- Các mô hình này giúp cách ly và bảo vệ vùng nội bộ khỏi tấn công bên ngoài.

### 3. Vùng DMZ (Demilitarized Zone)
- Là khu vực trung gian giữa mạng nội bộ và Internet, chứa các dịch vụ công cộng như Web, Mail, DNS...
- **DMZ có thể:**
- Phân lớp (Layered DMZ): đặt giữa 2 tường lửa.
- Nhiều giao diện (Multiple-interface): dùng firewall có nhiều cổng.
- Phức hợp (Complex DMZ): nhiều DMZ cho nhiều loại dịch vụ khác nhau.

### 4. Firewall phân tán
- Cài đặt firewall trực tiếp trên từng thiết bị đầu cuối (host-resident firewall).
- Có thể kiểm soát lưu lượng mạng và thiết lập luật bảo vệ cụ thể cho từng thiết bị.

### 5. Ánh xạ địa chỉ tĩnh (Static NAT)
- Dùng để ánh xạ giữa địa chỉ công cộng (Internet) và địa chỉ riêng (nội bộ).
- Cho phép thiết bị bên ngoài truy cập đến dịch vụ nội bộ thông qua địa chỉ công cộng.

### 6. Lọc nội dung
- **Dựa trên:**
- URL (địa chỉ web)
- Từ khoá
- Loại nội dung (video, phần mềm lậu, spam…)
- Chức năng thường được tích hợp vào proxy firewall.

### 7. Bộ nhớ đệm dữ liệu (Caching)
- Tường lửa có thể lưu trữ tạm thời dữ liệu từ trang web để phục vụ nhanh hơn cho các lần truy cập tiếp theo.

### 8. Các kỹ thuật điều khiển của firewall
- Theo dịch vụ: lọc theo IP, giao thức, cổng.
- Theo hướng lưu thông: phân biệt lưu thông vào/ra.
- Theo người dùng: xác thực người dùng.
- Theo hành vi: phát hiện hành vi truy cập bất thường.

### 9. Chiến lược kiểm soát truy cập
- Allow-all: cho phép mọi thứ trừ những gì bị cấm.
- Deny-all: chặn mọi thứ trừ những gì được phép. ✅ An toàn hơn.

### 10. Tập luật tường lửa (Firewall Rule Set)
- Là danh sách các điều kiện để quyết định cho phép hoặc ngăn chặn gói tin đi qua.
- Các luật nên được sắp xếp hợp lý, rõ ràng, tránh chồng chéo và xung đột.

### 🔥 CÂU HỎI TRẮC NGHIỆM – CHƯƠNG 2
1. Vai trò nào sau đây KHÔNG phải là chức năng chính của tường lửa?
A. Kiểm soát truy cập mạng
B. Lọc lưu lượng theo nội dung
C. Quản lý người dùng nội bộ
D. Ghi nhận hoạt động và báo cáo
👉 Đáp án: C

2. Kiến trúc nào cung cấp nhiều lớp bảo vệ nhất?
A. Dual-homed host
B. Screened host
C. Screened-subnet
D. DMZ đơn giản
👉 Đáp án: C

3. Trong kiến trúc Screened-subnet, Bastion Hosts thường được đặt ở đâu?
A. Mạng nội bộ
B. Ngoài tường lửa
C. DMZ (vùng phi quân sự)
D. Trên cùng router với người dùng
👉 Đáp án: C

4. DMZ là gì trong hệ thống tường lửa?
A. Một loại tường lửa vật lý
B. Mạng nội bộ ẩn
C. Vùng mạng trung gian chứa các dịch vụ công cộng
D. Tập hợp các luật firewall
👉 Đáp án: C

5. Ánh xạ địa chỉ tĩnh (Static NAT) có vai trò gì?
A. Gán IP nội bộ cho người dùng ngoài
B. Dịch địa chỉ IP công cộng thành IP nội bộ
C. Ẩn lưu lượng mạng nội bộ
D. Phân tích lưu lượng HTTP
👉 Đáp án: B

6. Lọc nội dung trên firewall có thể dựa vào yếu tố nào sau đây?
A. Số lần truy cập
B. Dung lượng RAM của người dùng
C. URL, từ khóa, loại nội dung
D. MAC address của trình duyệt
👉 Đáp án: C

7. Trong chiến lược kiểm soát truy cập, lựa chọn nào được xem là an toàn hơn?
A. Allow-all
B. Deny-all
C. Allow by default
D. Accept-all-except
👉 Đáp án: B

8. Firewall phân tán (distributed firewall) có đặc điểm gì?
A. Dùng một thiết bị tường lửa chính cho toàn mạng
B. Cài đặt tường lửa trên từng máy tính trong mạng
C. Chỉ áp dụng cho mạng không dây
D. Không cần thiết lập luật
👉 Đáp án: B

9. Bộ nhớ đệm của firewall (cache) giúp ích gì cho hiệu năng?
A. Tăng khả năng lưu trữ log
B. Giảm băng thông bằng cách lưu dữ liệu web để phản hồi nhanh
C. Phân phối tải giữa các firewall
D. Lưu toàn bộ packet thô để phân tích
👉 Đáp án: B

10. Kiểm soát dịch vụ trong firewall dựa trên yếu tố nào?
A. Lịch sử người dùng
B. Kích thước gói tin
C. Địa chỉ IP nguồn/đích, cổng, giao thức
D. Giao diện người dùng
👉 Đáp án: C

🧠 Câu hỏi trắc nghiệm nâng cao – Chương 2
1. Trong thiết kế DMZ dạng “Multiple Interface Firewall DMZ”, firewall có vai trò gì?
A. Chỉ kết nối mạng nội bộ
B. Kiểm soát lưu lượng giữa nhiều cổng mạng với các vùng khác nhau
C. Chỉ cho phép HTTP đi vào
D. Phân phối địa chỉ IP cho DMZ
👉 Đáp án: B

2. Lý do chính để sử dụng mô hình DMZ phức hợp là gì?
A. Giảm chi phí thiết bị
B. Tách biệt các mức bảo mật cho từng loại dịch vụ
C. Dễ cấu hình hơn DMZ chuẩn
D. Cho phép kết nối trực tiếp đến mạng nội bộ
👉 Đáp án: B

3. Điểm yếu lớn nhất của mô hình DMZ phức hợp là gì?
A. Không hỗ trợ mail server
B. Tạo ra nhiều lỗi NAT
C. Phức tạp khi cấu hình và quản trị
D. Không hỗ trợ HTTPS
👉 Đáp án: C

4. Host-resident firewall trong mô hình firewall phân tán được cài đặt ở đâu?
A. Trên một router chuyên dụng
B. Trên firewall trung tâm
C. Trên từng máy tính trong mạng
D. Trên thiết bị chuyển mạch (switch)
👉 Đáp án: C

5. Điểm mạnh của firewall phân tán là gì?
A. Không cần luật firewall
B. Dễ bị tấn công
C. Bảo vệ chi tiết từng thiết bị và dịch vụ
D. Chỉ hỗ trợ mạng LAN
👉 Đáp án: C

6. Trong quá trình lọc nội dung, firewall có thể chặn email spam bằng cách nào?
A. Kiểm tra header IP
B. Phân tích định dạng ảnh đính kèm
C. Sử dụng từ khóa hoặc địa chỉ gửi trong luật lọc
D. Chặn tất cả SMTP
👉 Đáp án: C

7. Kỹ thuật điều khiển nào giúp firewall phát hiện hành vi bất thường từ người dùng?
A. Kiểm soát theo giao diện
B. Kiểm soát theo cổng
C. Kiểm soát theo hành vi
D. Kiểm soát theo MAC address
👉 Đáp án: C

8. Trong lọc lưu lượng mạng, kiểm soát theo hướng lưu thông có nghĩa là gì?
A. Chỉ lọc gói tin vào
B. Chỉ lọc gói tin ra
C. Lọc theo chiều khởi tạo kết nối hoặc phản hồi
D. Dựa theo kích thước gói tin
👉 Đáp án: C

9. Dạng NAT nào thường được dùng để ánh xạ địa chỉ công cộng với máy chủ nội bộ cố định?
A. PAT (Port Address Translation)
B. Dynamic NAT
C. Static NAT
D. Overload NAT
👉 Đáp án: C

10. Khi firewall áp dụng chiến lược “deny-all”, điều gì xảy ra với gói tin không khớp bất kỳ luật nào?
A. Tự động cho phép
B. Được kiểm tra lại
C. Bị từ chối mặc định
D. Gửi đến router khác xử lý
👉 Đáp án: C

## Chương 3 – Hệ thống phát hiện và ngăn chặn xâm nhập mạng (IDS/IPS)

### 🔍 Mục tiêu chương:
- Giới thiệu về IDS (Intrusion Detection System) và IPS (Intrusion Prevention System) – hai công nghệ hỗ trợ tường lửa trong việc phát hiện và ngăn chặn các mối đe dọa mạng, đặc biệt là tấn công zero-day, malware, virus.

### 1. 🔐 Hạn chế của tường lửa truyền thống
- Tường lửa chỉ lọc dựa trên luật sẵn có.
- Không đủ khả năng phát hiện hành vi bất thường, hoặc ngăn chặn tấn công chưa được biết đến như zero-day exploit.
- Không dừng được gói tin đã qua nếu chúng là độc hại.

### 2. 🧠 Khái niệm về IDS và IPS
- IDS ( Intrusion Detection System): Phát hiện tấn công và gửi cảnh báo (Thụ động)

- IPS ( Intrusion Prevention System): Phát hiện và ngăn chặn ngay lập tức	Chủ động (Inline mode)

![so sánh ids và ips](image.png)


### 4. ⚙️ Cách hoạt động của IDS/IPS
- Dựa trên signatures (dấu hiệu mẫu) hoặc phân tích hành vi.
- **Cảm biến có thể cài đặt ở:**
- Router, Switch
- Máy chủ riêng
- Thiết bị chuyên dụng
- Máy khách

### 5. 🌐 Network-based IPS
- Theo dõi toàn bộ lưu thông mạng, chặn hành vi trái phép.
- Có thể triển khai qua: Cisco ASA, ISR, Catalyst 6500
- Có thể mở rộng dễ dàng khi mạng phát triển, chỉ cần gắn thêm cảm biến vào mạng con mới.

### 6. 🔄 Kết hợp IDS và IPS
- Có thể dùng đồng thời để bổ trợ cho nhau:
- IDS phân tích sâu các gói tin đã qua.
- IPS tập trung xử lý lưu thông đang diễn ra.
- Việc lựa chọn phụ thuộc vào mục tiêu an ninh mạng của tổ chức.
  
- **🧠 Kết luận**
- IDS và IPS là giải pháp cần thiết bổ sung cho tường lửa.
- IPS giúp phòng ngừa tấn công thời gian thực, còn IDS giám sát và cảnh báo.
- Không loại trừ nhau, nên cân nhắc dùng kết hợp để nâng cao bảo mật toàn diện.

Điểm khác biệt cơ bản giữa IDS và IPS là gì?
A. IDS hoạt động inline, IPS hoạt động promiscuous
B. IDS chủ động ngăn chặn, IPS chỉ cảnh báo
C. IDS thụ động cảnh báo, IPS chủ động ngăn chặn
D. IDS dùng rule, IPS dùng machine learning

Đáp án: C

Chế độ “promiscuous mode” thường áp dụng cho hệ thống nào?
A. IPS
B. IDS
C. Firewall
D. Router

Đáp án: B

IPS hoạt động ở chế độ nào để có thể ngăn chặn gói tin?
A. Offline mode
B. Passive mode
C. Inline mode
D. Hybrid mode

Đáp án: C

Ưu điểm của IDS so với IPS là gì?
A. Ngăn chặn tấn công ngay lập tức
B. Không ảnh hưởng đến hiệu suất mạng
C. Có thể dừng gói tin độc hại
D. Ít cảnh báo giả hơn

Đáp án: B

Một hệ thống IDS/IPS truyền thống thường phát hiện tấn công dựa vào gì?
A. Phân tích sâu payload (deep packet inspection)
B. Dấu hiệu mẫu (signatures)
C. Machine learning
D. Phân tích log người dùng

Đáp án: B

Zero-day exploit là gì?
A. Tấn công sử dụng lỗ hổng đã biết lâu ngày
B. Tấn công phát hiện và vá lỗi ngay trong ngày
C. Tấn công khai thác lỗ hổng mới chưa có signature
D. Tấn công từ nội bộ mạng

Đáp án: C

Điều gì xảy ra nếu một IPS bị quá tải hoặc hỏng?
A. Chỉ mất khả năng cảnh báo, mạng vẫn thông suốt
B. IPS chuyển sang chế độ promiscuous để cảnh báo
C. Gây gián đoạn nghiêm trọng, mọi gói tin bị chặn
D. Nó tự động tắt và không ảnh hưởng mạng

Đáp án: C

Công nghệ Network-based IPS thường triển khai như thế nào?
A. Cài đặt trên từng máy trạm
B. Dùng modules gắn vào switch/router hoặc thiết bị chuyên dụng
C. Chạy dưới dạng phần mềm trên server nội bộ
D. Chạy trực tiếp trên client

Đáp án: B

Khi kết hợp IDS và IPS, vai trò của IDS thường là gì?
A. Ngăn chặn gói tin inline
B. Phân tích sâu log để xác nhận cảnh báo của IPS
C. Cung cấp VPN
D. Dịch địa chỉ mạng

Đáp án: B

Yếu tố nào sau đây KHÔNG phải là hạn chế của IDS?
A. Không dừng được tấn công đang diễn ra
B. Phải được tinh chỉnh kỹ để giảm false positive
C. Gây ảnh hưởng nghiêm trọng đến hiệu suất mạng
D. Không thể ngăn chặn zero-day exploit theo luật có sẵn

Đáp án: C
1. IDS hoạt động bằng cách nào để phát hiện tấn công?
A. Chặn mọi gói tin từ bên ngoài
B. So sánh dữ liệu lưu thông với mẫu (signature) hoặc hành vi bất thường
C. Thay đổi địa chỉ IP nguồn
D. Giám sát hệ điều hành người dùng

Đáp án: B

2. Ưu điểm của IPS so với IDS là gì?
A. Không ảnh hưởng đến mạng
B. Có thể phát hiện hành vi của người dùng nội bộ
C. Có khả năng ngăn chặn gói tin độc hại ngay lập tức
D. Không cần cấu hình

Đáp án: C

3. Điểm yếu của IDS là gì trong việc đối phó với tấn công real-time?
A. Không phân tích được gói tin
B. Không theo dõi được TCP
C. Không ngăn chặn được tấn công đang diễn ra
D. Không ghi nhận log

Đáp án: C

4. Khi triển khai Network-based IPS, lợi ích chính là gì?
A. Quét sâu hệ điều hành
B. Giám sát toàn bộ lưu lượng mạng tại nhiều điểm
C. Bảo vệ máy tính cá nhân riêng lẻ
D. Không cần cấu hình luật

Đáp án: B

5. Zero-day exploit có thể bị phát hiện tốt nhất bằng cách nào?
A. Luật firewall tĩnh
B. IDS dùng mẫu signature
C. IDS/IPS sử dụng phân tích hành vi hoặc machine learning
D. NAT translation

Đáp án: C

6. Chế độ hoạt động "inline" của IPS nghĩa là gì?
A. Theo dõi log sau khi gói tin đi qua
B. Đặt bên ngoài firewall
C. Mọi gói tin đều phải đi qua IPS để kiểm tra trước khi được truyền tiếp
D. Chỉ cảnh báo nhưng không ngăn chặn

Đáp án: C

7. Hạn chế nào sau đây là đúng với IPS?
A. Không thể hoạt động khi mạng có NAT
B. Không phát hiện được port scan
C. Có thể gây độ trễ và ảnh hưởng hiệu suất mạng nếu quá tải
D. Không thể phân tích tầng ứng dụng

Đáp án: C

8. IDS và IPS có thể phối hợp với nhau như thế nào?
A. IDS thay thế hoàn toàn IPS
B. IPS tạo log, IDS ngăn chặn
C. IDS phân tích sâu các gói tin để hỗ trợ IPS ra quyết định
D. Cả hai cùng hoạt động độc lập và không tương tác

Đáp án: C

9. Loại tấn công nào sau đây là ví dụ điển hình của Zero-day?
A. Tấn công brute-force SSH
B. Tấn công từ chối dịch vụ (DoS)
C. Khai thác lỗ hổng chưa được công bố trên phần mềm mới
D. Quét cổng dịch vụ FTP

Đáp án: C

10. IPS có thể hoạt động ở tầng nào trong mô hình OSI?
A. Tầng 1–2
B. Tầng 2 đến tầng 7
C. Chỉ tầng 3
D. Chỉ tầng 7

Đáp án: B

## 📘 Introduction to AAA (Authentication, Authorization, and Accounting)

### 🔐 1. Giới thiệu về AAA
- **AAA là viết tắt của:**
- Authentication (Xác thực) – xác minh danh tính người dùng
- Authorization (Phân quyền) – xác định người dùng được phép làm gì
- Accounting (Kế toán) – ghi nhận hoạt động và sử dụng tài nguyên

### 🧩 2. Mô hình AAA tổng quát
 - **Gồm các thành phần:**
- User (Người dùng)
- AAA Client (NAS, AP, VPN...)
- AAA Proxy/Server
- AAA Server (xử lý xác thực và phân quyền)
- Sử dụng các giao thức AAA như RADIUS và Diameter

### 🧾 3. Authentication (Xác thực)
- Mục tiêu: xác minh danh tính người dùng.
- **Dựa trên các thông tin như:**
- Mật khẩu
- Token một lần
- Chứng chỉ số
- Sinh trắc học (vân tay, khuôn mặt...)

### 🛡️ 4. Authorization (Phân quyền)
- **Xác định quyền truy cập theo:**
- Cấu hình chính sách
- Loại dịch vụ: gán IP, QoS, mã hóa, giới hạn băng thông...
- Không nhất thiết phụ thuộc hoàn toàn vào xác thực.

### 📊 5. Accounting (Kế toán)
- Ghi nhận hoạt động của người dùng:
- ID người dùng
- Dịch vụ sử dụng
- Lưu lượng dữ liệu, thời gian phiên
- Phục vụ mục tiêu quản trị, lập hóa đơn, phân tích...

### 🌐 6. Giao thức AAA
- RADIUS (RFC 2865) – giao thức AAA truyền thống, UDP, dễ triển khai
- Diameter (RFC 6733) – kế thừa RADIUS với nhiều cải tiến:
- TCP/SCTP + TLS/DTLS/IPsec
- Peer-to-peer, mở rộng ứng dụng
- Routing theo "realm" (domain)
- Hỗ trợ tốt hơn cho mạng di động (3G/4G)

### 🛰️ 8. Ứng dụng thực tế
- RADIUS: WiFi, VPN, truy cập quay số (Dial-in), hotspot
- Diameter: LTE, VoIP, truy cập dữ liệu di động, roaming...

### 🔮 9. Tương lai
- RADIUS vẫn tồn tại, tiếp tục mở rộng (RADEXT)
- Diameter sẽ tiếp tục phát triển, vượt khỏi phạm vi AAA
- Hai giao thức sẽ cùng tồn tại và phục vụ các nhu cầu khác nhau

1. Mục tiêu chính của Authentication là gì?
A. Ghi nhận các hành động của người dùng
B. Kiểm tra quyền truy cập dịch vụ
C. Xác minh danh tính người dùng
D. Quản lý tài nguyên hệ thống

Đáp án: C

2. Trong ba thành phần của AAA, Authorization được thực hiện khi nào?
A. Trước khi xác thực
B. Sau khi xác thực thành công
C. Sau khi ghi log
D. Cùng lúc với xác thực

Đáp án: B

3. Accounting trong AAA liên quan đến hoạt động nào?
A. Quản lý người dùng qua mật khẩu
B. Ghi lại và phân tích dữ liệu sử dụng dịch vụ
C. Cấp phát địa chỉ IP
D. Xác minh quyền truy cập file

Đáp án: B

4. Giao thức AAA nào thường được dùng trong mạng Wi-Fi và VPN?
A. HTTP
B. RADIUS
C. DHCP
D. Telnet

Đáp án: B

5. Giao thức Diameter cải tiến hơn RADIUS ở điểm nào?
A. Dùng UDP, bảo mật hơn
B. Không cần xác thực
C. Hỗ trợ TCP, khả năng mở rộng tốt hơn
D. Dễ cấu hình hơn trên thiết bị cũ

Đáp án: C

6. Giao thức AAA nào phù hợp hơn với mạng LTE hoặc IMS?
A. RADIUS
B. Diameter
C. FTP
D. ICMP

Đáp án: B

7. Một ví dụ điển hình về xác thực trong mạng là gì?
A. Chia sẻ tài nguyên qua USB
B. Nhập mật khẩu để đăng nhập VPN
C. Dùng ping để kiểm tra kết nối
D. Tạo bản sao lưu dữ liệu

Đáp án: B

8. Authorization có thể kiểm soát điều gì?
A. Kiểu dịch vụ được phép truy cập
B. Thời gian hoạt động hệ thống
C. Tốc độ của CPU
D. Dung lượng ổ cứng

Đáp án: A

9. Tại sao Accounting quan trọng trong doanh nghiệp?
A. Dùng để cấp quyền admin
B. Dùng để phân tích hiệu suất ứng dụng
C. Dùng để xác định chi phí và trách nhiệm người dùng
D. Dùng để quản lý phần mềm mã nguồn mở

Đáp án: C

10. Giao thức RADIUS hoạt động chủ yếu trên lớp nào của mô hình OSI?
A. Tầng vật lý
B. Tầng liên kết dữ liệu
C. Tầng mạng
D. Tầng ứng dụng

Đáp án: D
1. Thành phần nào của AAA quyết định người dùng có được phép truy cập dịch vụ hay không?
A. Authentication
B. Authorization
C. Accounting
D. Proxy

Đáp án: B

2. Điều gì xảy ra nếu quá trình Authentication thất bại?
A. Người dùng vẫn được truy cập nhưng bị giới hạn
B. Hệ thống vẫn cho phép ghi log
C. Quá trình Authorization và Accounting sẽ không diễn ra
D. Người dùng được cấp quyền tối đa

Đáp án: C

3. Thông tin nào sau đây thường được ghi lại trong Accounting?
A. Mật khẩu người dùng
B. Giao thức mạng
C. Thời gian truy cập và dịch vụ đã sử dụng
D. Hệ điều hành máy khách

Đáp án: C

4. RADIUS là giao thức AAA hoạt động trên nền giao thức transport nào?
A. TCP
B. SCTP
C. UDP
D. ICMP

Đáp án: C

5. Diameter cải tiến hơn RADIUS ở điểm nào dưới đây?
A. Giảm độ trễ khi xác thực
B. Hỗ trợ vận hành peer-to-peer và mở rộng tốt hơn
C. Không cần bảo mật thông tin
D. Tối ưu hóa cho mạng LAN

Đáp án: B

6. Một ví dụ điển hình về Authorization trong hệ thống mạng là gì?
A. Nhập mật khẩu Wi-Fi
B. Phân quyền người dùng truy cập Internet 2 giờ mỗi ngày
C. Ghi log toàn bộ hoạt động FTP
D. Chạy lệnh ping

Đáp án: B

7. Tại sao RADIUS không phù hợp cho các hệ thống mạng di động 4G/5G?
A. Vì không hỗ trợ mã hóa
B. Vì không hỗ trợ roaming
C. Vì không đủ khả năng mở rộng và bảo mật như Diameter
D. Vì không hoạt động với hệ điều hành Linux

Đáp án: C

8. Trong kiến trúc AAA, thiết bị NAS đóng vai trò gì?
A. Xác thực người dùng cuối
B. Là nơi lưu log hoạt động mạng
C. Là trung gian chuyển tiếp yêu cầu xác thực từ người dùng đến AAA Server
D. Là máy chủ quản lý tài nguyên

Đáp án: C

9. Giao thức AAA nào sử dụng cấu trúc AVPs (Attribute-Value Pairs)?
A. RADIUS
B. Diameter
C. FTP
D. Telnet

Đáp án: B

10. Điều gì làm cho hệ thống AAA trở nên cần thiết trong mạng doanh nghiệp hiện đại?
A. Tăng tốc độ mạng LAN
B. Tự động cấu hình router
C. Quản lý truy cập tập trung, an toàn, và ghi nhận hành vi người dùng
D. Giảm chi phí phần cứng

Đáp án: C

## 📘 Tunneling & VPN

### 🔒 1. Vấn đề của mạng riêng truyền thống
- Các doanh nghiệp có nhiều LAN ở các địa điểm khác nhau cần kết nối bảo mật.
- Giải pháp cũ: Dùng đường truyền riêng vật lý giữa các địa điểm → chi phí rất cao.

### 🌐 2. VPN – Mạng riêng ảo
- Virtual Private Network (VPN): Giải pháp thay thế dùng hạ tầng Internet công cộng nhưng tạo cảm giác như dùng mạng riêng.
- Cung cấp kết nối bảo mật, tiết kiệm chi phí, và ẩn mạng nội bộ với người ngoài.

### 📦 3. Kỹ thuật Tunneling
- Tunneling: Kỹ thuật bọc (encapsulate) gói tin IP của mạng nội bộ vào một gói IP khác để truyền qua Internet.
- Thiết bị đầu cuối ở hai bên tunnel (VPN routers) sẽ đóng gói và giải mã dữ liệu.

### ⚙️ Quá trình hoạt động:
1. Máy LAN A gửi gói tin nội bộ (ví dụ 192.168.1.10 → 192.168.2.32)
2. Gói tin này được đóng gói vào một gói IP mới (gửi từ địa chỉ công cộng A đến địa chỉ công cộng B)
3. VPN router bên B giải nén gói và gửi vào LAN B.

### 🔐 4. Bảo mật trong tunneling
- Vấn đề: Hacker có thể giả mạo hoặc đọc gói tin nếu không được mã hóa.
- Giải pháp: Mã hóa gói tin trong tunnel bằng thuật toán đối xứng + quản lý khóa.

### 🛡️ 5. IPSEC (Internet Protocol Security)
- Chuẩn mã hóa và xác thực ở tầng IP (RFC 1825, 1827)
- 2 giao thức chính:

> - AH (Authentication Header): xác thực nguồn, đảm bảo gói tin không bị thay đổi
> - ESP (Encapsulating Security Payload): mã hóa toàn bộ gói tin

- 2 chế độ:
> - Transport mode: chỉ mã hóa phần dữ liệu
> - Tunnel mode: mã hóa toàn bộ gói IP

- Hỗ trợ nhiều thuật toán mã hóa: DES, 3DES, IDEA, RC4...
- Quản lý khóa bằng: Diffie-Hellman, RSA, hoặc thủ công

### 📡 6. PPTP – Point-to-Point Tunneling Protocol
- Do Microsoft phát triển, mở rộng từ PPP
- Hỗ trợ nhiều giao thức (IP, IPX, NetBEUI)
- Tuy nhiên: bảo mật kém hơn IPSEC → ít dùng trong môi trường yêu cầu bảo mật cao

1. Mục tiêu chính của VPN là gì?
A. Tăng tốc độ truyền dữ liệu qua Internet
B. Cho phép truy cập mạng riêng qua Internet một cách an toàn
C. Thay thế hoàn toàn firewall trong mạng LAN
D. Cấp phát địa chỉ IP động

Đáp án: B

2. Kỹ thuật tunneling hoạt động bằng cách nào?
A. Giảm kích thước gói tin để truyền nhanh hơn
B. Gửi gói tin trực tiếp giữa các mạng riêng
C. Bọc (encapsulate) gói tin nội bộ vào gói IP mới để truyền qua Internet
D. Tăng dung lượng băng thông mạng

Đáp án: C

3. Trong tunneling, thiết bị nào thực hiện việc mã hóa và giải mã gói tin?
A. Máy chủ DNS
B. Thiết bị đầu cuối người dùng
C. VPN Gateway / VPN Router
D. Web proxy

Đáp án: C

4. Rủi ro bảo mật khi sử dụng tunneling mà không mã hóa là gì?
A. Tốc độ mạng bị giảm đáng kể
B. Gói tin bị thất lạc
C. Dữ liệu có thể bị đọc hoặc giả mạo bởi kẻ tấn công
D. Không thể định tuyến được gói tin

Đáp án: C

5. Giao thức bảo mật IP được sử dụng rộng rãi trong VPN là gì?
A. FTP
B. HTTP
C. IPSec
D. TCP/IP

Đáp án: C

6. Giao thức nào trong IPSec cung cấp khả năng mã hóa gói tin?
A. PPP
B. AH (Authentication Header)
C. ESP (Encapsulating Security Payload)
D. DHCP

Đáp án: C

7. Chế độ nào của IPSec mã hóa toàn bộ gói IP?
A. Clear mode
B. Split mode
C. Tunnel mode
D. Transport mode

Đáp án: C

8. Giao thức nào được Microsoft phát triển để mở rộng PPP và hỗ trợ tunneling?
A. L2TP
B. PPTP
C. IPX/SPX
D. SNMP

Đáp án: B

9. Lý do nào sau đây khiến PPTP không còn được sử dụng phổ biến trong các hệ thống yêu cầu bảo mật cao?
A. Không hỗ trợ đa giao thức
B. Không tương thích với thiết bị mới
C. Bảo mật yếu hơn so với IPSec
D. Không hỗ trợ mã hóa

Đáp án: C

10. Giao thức IPsec sử dụng thuật toán nào sau đây để trao đổi khóa bảo mật?
A. SHA-1
B. Diffie-Hellman
C. PPPoE
D. CRC32

Đáp án: B
1. Giao thức IPSec hoạt động ở lớp nào của mô hình OSI?
A. Tầng ứng dụng
B. Tầng liên kết dữ liệu
C. Tầng mạng (Network Layer)
D. Tầng vận chuyển

Đáp án: C

2. Giao thức nào trong IPSec cung cấp chức năng mã hóa dữ liệu?
A. AH (Authentication Header)
B. GRE
C. ESP (Encapsulating Security Payload)
D. ICMP

Đáp án: C

3. Điểm khác biệt chính giữa Tunnel mode và Transport mode trong IPSec là gì?
A. Tunnel mode chỉ dùng cho mạng LAN
B. Tunnel mode mã hóa toàn bộ gói IP, Transport mode chỉ mã hóa payload
C. Transport mode nhanh hơn do không mã hóa
D. Cả hai chế độ đều không hỗ trợ mã hóa

Đáp án: B

4. Thuật toán nào thường được IPSec sử dụng để trao đổi khóa bảo mật?
A. AES
B. RSA
C. Diffie-Hellman
D. MD5

Đáp án: C

5. IPSec được sử dụng phổ biến nhất trong trường hợp nào sau đây?
A. Mã hóa email
B. Truy cập website
C. VPN giữa hai chi nhánh doanh nghiệp (site-to-site VPN)
D. Giải nén file nén

Đáp án: C

6. Điều gì xảy ra nếu IPSec không sử dụng thuật toán xác thực?
A. Gói tin vẫn được mã hóa an toàn
B. Nguy cơ bị giả mạo và thay đổi nội dung trong quá trình truyền
C. Tốc độ VPN nhanh hơn
D. Không ảnh hưởng đến kết nối

Đáp án: B

7. Giao thức AH trong IPSec có nhược điểm gì so với ESP?
A. Không hỗ trợ mã hóa dữ liệu
B. Không thể xác thực nguồn gửi
C. Không sử dụng trong VPN
D. Không chạy được trên mạng IPv6

Đáp án: A

8. Thuật toán nào dưới đây không phải là thuật toán mã hóa trong IPSec?
A. 3DES
B. AES
C. RC4
D. CRC32

Đáp án: D

9. Tại sao cần quản lý khóa trong VPN sử dụng IPSec?
A. Để giới hạn băng thông
B. Để ghi log người dùng
C. Để đảm bảo hai bên giao tiếp có thể mã hóa và giải mã đúng cách
D. Để phân chia VLAN

Đáp án: C

10. Một đặc điểm nổi bật của IPSec so với PPTP là gì?
A. IPSec chạy trên TCP, còn PPTP dùng UDP
B. PPTP bảo mật mạnh hơn
C. IPSec hỗ trợ mã hóa và xác thực mạnh hơn, được chuẩn hóa rộng rãi hơn
D. PPTP chạy chậm hơn vì mã hóa cao hơn

Đáp án: C
