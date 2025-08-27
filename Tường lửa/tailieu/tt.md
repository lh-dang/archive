- **3 kiến trúc chính:**
- **Dual-homed host:** 1 máy 2 card mạng (tắt định tuyến).
- **Screened host:** Kết hợp router lọc gói + Bastion host.
- **Screened-subnet (DMZ):** Mạng đệm giữa 2 firewall (ngoài/trong).hoặc một tường lửa với nhiều giao diện

15 Câu Hỏi Trắc Nghiệm về Tường Lửa (Firewall) – Chương 1
Phần 1: Khái niệm và chức năng cơ bản
Tường lửa (Firewall) là gì?
a) Phần mềm diệt virus
b) Hệ thống kiểm soát truy cập giữa các mạng có mức độ an ninh khác nhau
c) Thiết bị mở rộng tín hiệu WiFi
d) Công cụ quản lý dữ liệu đám mây
→ Đáp án: b

Chức năng chính của tường lửa là gì?
a) Tăng tốc độ Internet
b) Ngăn chặn truy cập trái phép và kiểm soát lưu lượng mạng
c) Sao lưu dữ liệu tự động
d) Quản lý mật khẩu người dùng
→ Đáp án: b

NAT (Network Address Translation) trong tường lửa có tác dụng gì?
a) Mã hóa dữ liệu
b) Ẩn địa chỉ IP nội bộ khỏi Internet
c) Chặn quảng cáo trên trình duyệt
d) Tăng băng thông mạng
→ Đáp án: b

Tường lửa KHÔNG thể ngăn chặn loại tấn công nào sau đây?
a) DDoS từ Internet
b) Lây nhiễm virus qua USB
c) Tấn công Social Engineering (lừa đảo)
d) Xâm nhập qua kết nối Dial-up/WiFi không qua firewall
→ Đáp án: c, d

Phần 2: Phân loại tường lửa
Tường lửa lọc gói (Packet Filtering) hoạt động ở tầng nào trong mô hình OSI?
a) Tầng 1 (Vật lý)
b) Tầng 3-4 (Mạng & Giao vận)
c) Tầng 7 (Ứng dụng)
d) Tầng 2 (Liên kết dữ liệu)
→ Đáp án: b

Tường lửa trạng thái (Stateful Firewall) khác tường lửa lọc gói ở điểm nào?
a) Kiểm tra trạng thái phiên kết nối (TCP)
b) Chỉ lọc theo địa chỉ IP
c) Không hỗ trợ NAT
d) Chỉ dùng cho mạng không dây
→ Đáp án: a

Proxy ứng dụng (Application-level Gateway) có đặc điểm gì?
a) Chỉ kiểm tra địa chỉ IP
b) Kiểm tra sâu giao thức ứng dụng (HTTP, FTP)
c) Không thể chặn virus
d) Hoạt động như một switch mạng
→ Đáp án: b

Cổng mạch (Circuit-level Gateway) làm nhiệm vụ gì?
a) Chuyển tiếp kết nối TCP mà không kiểm tra nội dung
b) Lọc website dựa trên từ khóa
c) Mã hóa toàn bộ dữ liệu
d) Chặn tất cả lưu lượng UDP
→ Đáp án: a

Phần 3: Kiến trúc tường lửa
Kiến trúc Dual-homed Host Firewall có đặc điểm gì?
a) Dùng nhiều Bastion Host
b) Máy tính có ≥2 giao diện mạng, tắt chức năng định tuyến
c) Yêu cầu 3 router lọc gói
d) Chỉ dành cho mạng không dây
→ Đáp án: b

Bastion Host trong Screened Host Firewall đóng vai trò gì?
a) Thiết bị lưu trữ dữ liệu
b) Điểm duy nhất được phép giao tiếp với Internet
c) Phần mềm diệt virus
d) Công cụ quản lý mật khẩu
→ Đáp án: b

Kiến trúc Screened-subnet (DMZ) có ưu điểm gì?
a) Chi phí thấp nhất
b) Bảo mật nhiều lớp (router ngoài, DMZ, router trong)
c) Không cần cấu hình
d) Chỉ dùng cho mạng cá nhân
→ Đáp án: b

Nhược điểm của Screened Host Firewall là gì?
a) Bastion Host bị tấn công → Mạng nội bộ gặp rủi ro
b) Không thể chặn virus
c) Tốn nhiều điện năng
d) Không hỗ trợ IPv6
→ Đáp án: a

Phần 4: Câu hỏi tổng hợp
Tường lửa có thể kết hợp với công nghệ nào để tăng cường bảo mật?
a) IDS/IPS (Hệ thống phát hiện/chống xâm nhập)
b) Phần mềm chỉnh sửa ảnh
c) Ổ cứng di động
d) Loa Bluetooth
→ Đáp án: a

Mô hình nào phù hợp cho ngân hàng hoặc cơ quan chính phủ?
a) Dual-homed Host
b) Screened Host
c) Screened-subnet (DMZ)
d) Không cần tường lửa
→ Đáp án: c

Tại sao tường lửa không ngăn được tấn công Social Engineering?
a) Vì nó dựa trên thao tác lừa đảo người dùng, không liên quan đến lưu lượng mạng
b) Vì tường lửa chỉ chặn virus
c) Vì Social Engineering dùng giao thức UDP
d) Vì lỗi phần cứng firewall
→ Đáp án: a

1. Phân biệt giữa Packet Filtering Firewall và Stateful Firewall
Câu hỏi:
Tường lửa Stateful khác tường lửa lọc gói (Packet Filtering) ở điểm nào?

A) Stateful chỉ lọc theo địa chỉ IP

B) Stateful theo dõi trạng thái kết nối (TCP/UDP session)

C) Stateful không hỗ trợ NAT

D) Stateful chỉ hoạt động ở tầng ứng dụng
✅ Đáp án: B

2. Vai trò của Bastion Host trong Screened-subnet
Câu hỏi:
Bastion Host trong kiến trúc Screened-subnet (DMZ) thường đóng vai trò gì?

A) Lọc gói tin từ Internet

B) Cung cấp dịch vụ công cộng (Web, Mail)

C) Định tuyến giữa các mạng con

D) Mã hóa dữ liệu nội bộ
✅ Đáp án: B

3. Giới hạn của tường lửa
Câu hỏi:
Tường lửa KHÔNG thể ngăn chặn loại tấn công nào sau đây?

A) DDoS qua Internet

B) Lừa đảo Social Engineering

C) Xâm nhập qua cổng mở (open port)

D) Virus lây qua email
✅ Đáp án: B

4. Kiến trúc Dual-homed Host
Câu hỏi:
Điều nào sau đây KHÔNG đúng về Dual-homed Host Firewall?

A) Có ít nhất 2 card mạng

B) Tự động định tuyến giữa các giao diện

C) Là điểm duy nhất kết nối Internet và mạng nội bộ

D) Chi phí thấp, dễ triển khai
✅ Đáp án: B (Phải tắt chức năng định tuyến)

5. Chức năng NAT trong Firewall
Câu hỏi:
NAT (Network Address Translation) trong tường lửa có tác dụng gì?

A) Tăng tốc độ truy cập Internet

B) Ẩn địa chỉ IP nội bộ khỏi Internet

C) Chặn website độc hại

D) Mã hóa dữ liệu end-to-end
✅ Đáp án: B

6. Proxy ứng dụng (Application-level Gateway)
Câu hỏi:
Proxy ứng dụng hoạt động ở tầng nào trong mô hình OSI?

A) Tầng 1 (Vật lý)

B) Tầng 3 (Mạng)

C) Tầng 4 (Giao vận)

D) Tầng 7 (Ứng dụng)
✅ Đáp án: D

7. Screened Host Firewall
Câu hỏi:
Trong Screened Host Firewall, Screening Router có nhiệm vụ gì?

A) Chạy các dịch vụ Proxy

B) Lọc gói tin thô (IP/Port) trước khi đến Bastion Host

C) Mã hóa dữ liệu nội bộ

D) Cân bằng tải giữa các Bastion Host
✅ Đáp án: B

8. Đặc điểm của DMZ (Screened-subnet)
Câu hỏi:
Mạng DMZ trong kiến trúc Screened-subnet thường chứa những gì?

A) Máy trạm của nhân viên

B) Máy chủ dịch vụ công cộng (Web, Mail)

C) Database server nội bộ

D) Thiết bị mạng không dây
✅ Đáp án: B

9. Cổng mạch (Circuit-level Gateway)
Câu hỏi:
Cổng mạch (Circuit-level Gateway) hoạt động dựa trên nguyên tắc nào?

A) Kiểm tra nội dung từng gói tin

B) Thiết lập kết nối TCP ủy quyền, không kiểm tra dữ liệu

C) Chặn tất cả lưu lượng UDP

D) Mã hóa toàn bộ traffic
✅ Đáp án: B

10. Lựa chọn kiến trúc phù hợp
Câu hỏi:
Kiến trúc tường lửa nào phù hợp nhất cho ngân hàng?

A) Dual-homed Host

B) Screened Host

C) Screened-subnet (DMZ)

D) Không cần tường lửa
✅ Đáp án: C (Do yêu cầu bảo mật cao)

---
