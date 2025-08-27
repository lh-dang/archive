# GQSCM



## Chương 1

1. Lập tài liệu hệ thống mạng

* **Đường cơ sở mạng:** Tập hợp giá trị tham số thu thập trong điều kiện hoạt động ổn định, dùng để so sánh khi có sự cố.
* **Bảng cấu hình mạng:** Lưu thông tin phần cứng, phần mềm, địa chỉ IP/MAC, giao thức định tuyến, vị trí lắp đặt.
* **Bảng cấu hình hệ thống đầu cuối:** Ghi lại thông tin máy chủ, máy trạm (hệ điều hành, địa chỉ IP, ứng dụng mạng).
* **Sơ đồ hình trạng mạng:** Minh họa cách thiết bị kết nối, bao gồm địa chỉ IP, giao diện, giao thức định tuyến.



2\. Quy trình lập tài liệu

* **Thu thập thông tin từ thiết bị** bằng các lệnh như ping, telnet, traceroute, show ip interface brief, show ip route, show cdp neighbor detail.
* Cập nhật thông tin vào sơ đồ mạng và kiểm tra tính đầy đủ.



3\. Thiết lập đường cơ sở mạng

* **Bước 1:** Xác định kiểu dữ liệu cần thu thập (hiệu suất CPU, lưu lượng giao diện).
* **Bước 2:** Chọn thiết bị và cổng cần giám sát (máy chủ, người dùng chủ chốt).
* **Bước 3:** Xác định thời gian thu thập (từ 2-4 tuần để phản ánh xu hướng hoạt động).
* Công cụ hỗ trợ: SolarWinds, Wireshark, Fluke Network SuperAgent.



4\. Phần cứng hỗ trợ khắc phục sự cố

* **Mô-đun phân tích mạng (NAM):** Giám sát lưu lượng, giải mã gói tin.
* **Bộ đo đa năng kỹ thuật số (DMM):** Kiểm tra điện áp, dòng điện.
* **Bộ kiểm tra cáp mạng:** Phát hiện đứt cáp, chập mạch.
* **Bộ phân tích cáp mạng:** Kiểm tra cáp đồng/quang, xác định lỗi.
* **Bộ phân tích mạng cầm tay:** Giám sát hiệu suất thiết bị, VLAN.

5\. Tài nguyên hỗ trợ

Phần mềm: WhatsUp Gold, SolarWinds, Wireshark.

Trang web: Cisco, Fluke Networks, hướng dẫn sử dụng công cụ.



**Kết luận**

Tài liệu cung cấp kiến thức nền tảng về quản trị mạng, từ lập tài liệu đến thiết lập đường cơ sở và sử dụng công cụ phần cứng/phần mềm để giải quyết sự cố, giúp nâng cao hiệu quả quản lý hệ thống mạng.

## Chương 2 : Các phương pháp và công cụ giải quyết sự cố mạng

### 1\. Cách tiếp cận tổng quát để giải quyết sự cố
**- Tiếp cận dựa vào lý thuyết:**
- Phân tích tỉ mỉ từng chi tiết để tìm nguyên nhân gốc rễ.
- Ưu điểm: Độ tin cậy cao.
- Nhược điểm: Tốn nhiều thời gian, khó áp dụng khi hệ thống cần hoạt động liên tục.
**- Tiếp cận "thử và sai":**
- Thay thế phần cứng/cài lại phần mềm cho đến khi hệ thống hoạt động.
- Ưu điểm: Khắc phục nhanh.
- Nhược điểm: Không xác định được nguyên nhân gốc, rủi ro hư hỏng tiềm ẩn.

**Tiếp cận có hệ thống:**
- Kết hợp ưu điểm của cả hai phương pháp trên.
- Phân tích từ tổng thể hệ thống, giảm thời gian chẩn đoán.

### 2\. Căn cứ vào mô hình phân tầng để khắc phục sự cố
**- Mô hình OSI và TCP/IP:**
- OSI gồm 7 tầng (Vật lý → Ứng dụng), TCP/IP gồm 4 tầng (Truy cập mạng → Ứng dụng).
- Các thiết bị tương ứng với từng tầng:
>  Tầng 1-2: Hub, switch.
> Tầng 3: Router.
> Tầng 4-7: Firewall, máy chủ ứng dụng.
### 3. Quy trình xử lý sự cố
**Thu thập thông tin:**
- Ghi nhận triệu chứng từ người dùng, hệ thống, và so sánh với đường cơ sở.
- Sử dụng lệnh ping, traceroute, show ip interface brief.
**Cách ly vấn đề:**
- Xác định phạm vi sự cố (thiết bị, tầng mạng).
- Loại trừ các nguyên nhân không liên quan.
**Khắc phục vấn đề:**
- Áp dụng giải pháp và kiểm tra hiệu quả.
- Nếu giải pháp gây ra vấn đề mới, quay lại giai đoạn 1.

### 1. Phương pháp khắc phục sự cố
**Từ dưới lên (Bottom-up):**
- Bắt đầu từ tầng Vật lý (Layer 1) lên đến tầng Ứng dụng.
- Phù hợp khi nghi ngờ lỗi phần cứng hoặc kết nối vật lý.

**Từ trên xuống (Top-down):**
- Bắt đầu từ tầng Ứng dụng (Layer 7) xuống tầng Vật lý.
- Hiệu quả khi sự cố liên quan đến phần mềm hoặc ứng dụng.

**Chia để trị (Divide and conquer):**
- Kiểm tra từng tầng dựa trên triệu chứng, kết hợp kinh nghiệm.

### 5. Công cụ hỗ trợ
**Phần mềm:**

- Giám sát và phân tích: Wireshark, SolarWinds, CiscoView, HP OpenView.

- Quản lý lỗi: What’s Up Gold.

**Phần cứng:**
- Bộ kiểm tra cáp (Fluke CableIQ).
- Bộ phân tích mạng (Fluke OptiView).
- Mô-đun phân tích mạng (Cisco NAM).

### 6. Tài liệu hóa sự cố
**Sơ đồ mạng:**

- Vật lý: Vị trí thiết bị, loại cáp, đầu nối.
- Luận lý: Địa chỉ IP, giao thức định tuyến, VLAN.

**Ghi chú chi tiết:**

- Triệu chứng, nguyên nhân, giải pháp đã áp dụng.
- Giúp xử lý nhanh các sự cố tương tự trong tương lai.

## Chương 3 Khắc phục sự cố ở tầng Vật lý
### 1. Mục đích & Yêu cầu
**Mục đích:**
- Cung cấp kiến thức về triệu chứng, nguyên nhân và cách khắc phục sự cố ở tầng Vật lý (Layer 1) trong mô hình OSI.
**Yêu cầu:**
- Sinh viên nhận biết được các sự cố vật lý và áp dụng phương pháp xử lý phù hợp.

### 2. Triệu chứng sự cố tầng Vật lý
**Hiệu suất thấp hơn đường cơ sở:**
- Do cấu hình hệ thống yếu, quá tải máy chủ, hoặc cáp/chuyển mạch không đạt chuẩn.

**Mất kết nối:**
- Nguyên nhân: Hỏng cáp, đầu nối lỏng, oxy hóa tiếp xúc. Kiểm tra bằng lệnh ping.

**Đụng độ mạng (Collision):**
- Xảy ra khi tỉ lệ đụng độ >5% (do cáp kém chất lượng, nhiễu điện từ).

**Tắc nghẽn cổ chai:**
- Router/switch bị quá tải do chuyển hướng lưu lượng.

**CPU quá tải:**
- Thiết bị vượt ngưỡng thiết kế, dẫn đến ngừng hoạt động.

**Thông báo lỗi trên giao diện thiết bị:**
- Ví dụ: đèn báo link down, log lỗi phần cứng.

### 3. Nguyên nhân chính gây sự cố
**Nguồn điện:**
- Bộ nguồn hỏng, điện áp không ổn định.

**Phần cứng:**
- Card mạng (NIC) lỗi gây jabber (truyền dữ liệu ngẫu nhiên), cáp không đạt chuẩn.

**Cáp mạng:**
- Cáp xoắn đôi: Đứt gãy, dùng sai loại (thẳng/chéo).
- Cáp quang: Đầu nối bẩn, uốn cong quá mức.
- Cáp đồng trục: Đầu nối BNC/T lỗi.

**Suy giảm tín hiệu:**
- Chiều dài cáp vượt quá 100m (Ethernet), tiếp xúc kém do oxy hóa.

**Nhiễu điện từ (EMI):**
- Nhiễu từ động cơ điện, sóng radio, cáp chạy song song gây nhiễu chéo (NEXT).

**Cấu hình sai:**
- Tốc độ port (10/100/1000 Mbps), chế độ duplex (half/full), VLAN không khớp.

### 4. Phương pháp khắc phục
**Kiểm tra vật lý:**
- Đèn báo trên thiết bị (link/activity).
- Đầu nối cáp chặt chẽ, không oxy hóa.

**Dùng công cụ kiểm tra cáp:**
- Fluke CableIQ để phát hiện đứt gãy, nhiễu.

**Xác minh cấu hình:**
- Tốc độ port, duplex mode, VLAN trên switch.

**Phân tích thống kê lỗi:**
- Lệnh show interface trên Cisco thiết bị để kiểm tra collision/error rate.

**Thay thế phần cứng:**
- Nếu nghi ngờ NIC, cáp, hoặc nguồn điện hỏng.

### 5. Công cụ hỗ trợ
**Phần cứng:**
- Bộ kiểm tra cáp (Fluke CableIQ), đồng hồ đo điện đa năng (DMM).

**Phần mềm:**
- Hiển thị thông số lỗi qua lệnh CLI (ví dụ: show interface trên Cisco).

## Chương 4: tầng liên kết dữ liệu (Layer 2)

### Mục đích:
- Giải quyết sự cố liên quan đến các giao thức như PPP, Frame Relay, STP (Spanning Tree Protocol), và mạng không dây (WLAN).
- Lưu ý khi lập kế hoạch kết nối mạng diện rộng (WAN).

### Yêu cầu:
- Sinh viên cần nắm vững triệu chứng, nguyên nhân và cách khắc phục sự cố.
- Hiểu rõ hoạt động của các giao thức PPP, Frame Relay, STP.
- Biết cách thiết kế mạng WAN hiệu quả.


**- Triệu chứng sự cố ở tầng liên kết dữ liệu**
1. Mất kết nối hoặc chức năng không hoạt động: 
- Ngừng trao đổi khung dữ liệu.

2. Hiệu suất mạng thấp:
- Khung truyền theo đường không hợp lý (ví dụ: STP hoạt động kém).
- Khung bị hủy do lỗi truy cập.
3. Quá nhiều khung quảng bá (broadcast):
- Do ứng dụng cấu hình kém, miền quảng bá quá lớn, hoặc lỗi STP/định tuyến.
4. Thông điệp điều khiển báo lỗi:
- Ví dụ: "line protocol down" khi kiểm tra giao diện thiết bị.

**Nguyên nhân sự cố**
1. Lỗi đóng gói (encapsulation):
- Khung truyền không khớp giữa bên gửi và bên nhận (ví dụ: HDLC vs PPP).

2. Lỗi ánh xạ địa chỉ:
- Sai sót trong ánh xạ địa chỉ tầng mạng sang địa chỉ vật lý (ví dụ: ARP/I-ARP).

3. Lỗi khung:
- Khung không đúng định dạng byte, do nhiễu đường truyền hoặc cáp hỏng.

4. Vòng quần STP:
- Xảy ra khi không có cổng bị khóa, gây ngập lụt lưu lượng.

**Cách khắc phục sự cố**
1. Với giao thức PPP:
- Kiểm tra cấu hình đóng gói ở cả hai đầu.
- Xác nhận LCP (Link Control Protocol) đàm phán thành công.
- Kiểm tra cấu hình chứng thực (nếu có).

2. Với Frame Relay:
- Kiểm tra kết nối vật lý (CSU/DSU).
- Xác nhận LMI (Local Management Interface) giữa router và nhà cung cấp.
- Kiểm tra trạng thái PVC (Permanent Virtual Circuit).
- Đảm bảo kiểu đóng gói phù hợp (Frame Relay vs HDLC).

3. Với STP:
- Nhận diện vòng quần qua triệu chứng (CPU cao, khung bị hủy).
- Xác định phạm vi ảnh hưởng.
- Ngắt vòng quần bằng cách tắt cổng liên quan.
- Tìm nguyên nhân (lỗi cấu hình, BPDU không nhận được).
- Khôi phục liên kết dự phòng sau khi sửa lỗi.
4. Với mạng không dây (WLAN):
- Cách ly máy tính có vấn đề, kiểm tra IP và cấu hình bảo mật.
- Xác nhận trạng thái vật lý của thiết bị (AP, nguồn điện).
- Kiểm tra kênh tần số, nhiễu RF (từ lò vi sóng, điện thoại).
- Điều chỉnh vị trí và hướng ăng-ten để tối ưu phủ sóng.
- Kiểm tra cấu hình chứng thực và mã hóa (WPA2, AES).

**Thiết kế mạng diện rộng (WAN)**
1. Các bước thiết kế:
- Xác định vị trí mạng LAN.
- Phân tích lưu lượng mạng.
- Chọn hình trạng kết nối (sao, phân cấp).
- Tính toán băng thông.
- Chọn công nghệ phù hợp (Leased Line, Frame Relay, xDSL, Metro Ethernet).
- Đánh giá chi phí và hiệu quả.

2. Các vấn đề cần lưu ý:
- Độ trễ, bảo mật, QoS (Quality of Service).
- Lựa chọn giữa mạng riêng hoặc công cộng.

## Chương 5: Khắc phục sự cố mạng ở tầng mạng (Layer 3)

### Mục đích:
- Bao gồm sự cố định tuyến tĩnh/động, VLAN, và kết nối thiết bị.


### 1.  Triệu chứng sự cố ở tầng mạng
1. Mất kết nối hoặc lỗi mạng:
- Gói tin không thể truyền đến đích do lỗi định tuyến hoặc cấu hình sai.

2. Hiệu suất mạng thấp:
- Độ trễ cao, mất gói tin, hoặc tắc nghẽn do định tuyến không tối ưu.

### 2. Giải quyết sự cố định tuyến
**a. Định tuyến tĩnh**
1. Nguyên nhân lỗi:
- Cấu hình sai địa chỉ mạng hoặc gateway.
- Tạo vòng lặp định tuyến (routing loop).
- Thiếu route đến mạng đích.
2. Giải pháp:
- Kiểm tra lại bảng định tuyến bằng lệnh show ip route.
- Xác minh cấu hình gateway và subnet mask.

**b. Định tuyến động (RIP, OSPF, EIGRP)**
1. Nguyên nhân lỗi:
- Giao thức không đồng bộ giữa các router (vd: OSPF area ID khác nhau).
- Chứng thực sai (nếu có).
- Bảng định tuyến không cập nhật do lỗi kết nối vật lý.

2. Giải pháp:
- Dùng lệnh debug để theo dõi quá trình trao đổi thông tin định tuyến.
- Kiểm tra cấu hình chứng thực và tham số giao thức (vd: OSPF timer).

### 3. Sự cố liên quan đến VLAN (Virtual LAN)
**Các lỗi phổ biến:**

1. Cổng trunk không đối xứng:
- VLAN trên hai switch không khớp → mất kết nối giữa các VLAN.
- Giải pháp: Cấu hình lại cổng trunk với danh sách VLAN cho phép.

2. Native VLAN không khớp:
- Native VLAN trên hai đầu trunk khác nhau (vd: VLAN 99 vs VLAN 100).

3. Gán sai cổng vào VLAN:
- PC kết nối vào cổng không thuộc VLAN mong muốn.
- Lỗi sub-interface trên router:
- Gán sai VLAN ID cho sub-interface (vd: encapsulation dot1q 10 bị nhập thành 1).

4. Công cụ kiểm tra:
- Lệnh show interfaces trunk để xem cấu hình trunk.
- Lệnh show vlan brief để kiểm tra VLAN trên switch.

5. Quy trình khắc phục sự cố tổng quát
**Xác định sự thay đổi gần đây:**
- Thiết bị mới, cấu hình định tuyến thay đổi, hoặc VLAN bị chỉnh sửa.
- Kiểm tra kết nối vật lý:
- Nguồn điện, cáp, nhiệt độ thiết bị.

**Kiểm tra bảng định tuyến:**
- Thiếu route hoặc route không mong muốn.

**Sử dụng lệnh debug:**
- Theo dõi cập nhật định tuyến động (vd: debug ip ospf events).

## Chương 6: 

### Mục đích:

Cung cấp kiến thức về triệu chứng, nguyên nhân và giải pháp cho các sự cố ở tầng vận chuyển (Layer 4), đặc biệt liên quan đến ACL (Access Control List) và NAT (Network Address Translation).

### 1. Triệu chứng sự cố ở tầng vận chuyển
**Gián đoạn mạng:**
- Mất kết nối do cấu hình sai ACL hoặc NAT.

**Vấn đề an ninh:**
- Lỗ hổng bảo mật do ACL không kiểm soát được lưu lượng.

**Hiệu suất thấp:**
- Độ trễ tăng do xử lý ACL/NAT không tối ưu.

### 2. Các vấn đề liên quan đến ACL (Access Control List)
a. Lỗi phổ biến
- Áp dụng sai lưu lượng:
ACL được áp dụng sai hướng (inbound/outbound) hoặc sai giao diện.
→ Giải pháp: Kiểm tra hướng và giao diện áp dụng ACL.

**Thứ tự câu lệnh:**
- Các rule trong ACL được xử lý từ trên xuống, nên rule cụ thể phải đặt trước rule tổng quát.
→ Giải pháp: Sắp xếp rule theo thứ tự ưu tiên.

**Mặc định "deny any":**
- ACL mặc định chặn mọi lưu lượng không khớp với rule nào.
→ Giải pháp: Thêm rule permit any nếu cần cho phép lưu lượng còn lại.

b. Các lỗi khác
**Sai wildcard mask:**
Ví dụ: Dùng 0.0.0.255 thay vì 0.0.0.0 để chỉ một host.

**Chọn sai giao thức (TCP/UDP):**
- Cấu hình cổng dịch vụ sai (vd: cho phép cổng 80 nhưng dùng UDP thay vì TCP).

**Giao thức không phổ biến:**
- Các giao thức VPN (IPSec) có thể bị chặn nếu ACL không được cấu hình phù hợp.

### 3. Các vấn đề liên quan đến NAT (Network Address Translation)
a. Lỗi phổ biến
**Xung đột với DHCP/BOOTP:**
- NAT yêu cầu địa chỉ IP cố định, trong khi DHCP cấp IP động.
→ Giải pháp: Dùng IP helper để hỗ trợ DHCP qua NAT.

**Ảnh hưởng đến DNS/WINS:**
- Máy chủ DNS bên ngoài không nhận diện được địa chỉ private sau NAT.
→ Giải pháp: Cấu hình NAT tĩnh hoặc DNS forwarding.

**Giao thức đường hầm (VPN):**
- IPSec/GRE không tương thích với NAT do mã hóa header.
→ Giải pháp: Dùng NAT-T (NAT Traversal) hoặc cấu hình NAT exemption.

b. Cấu hình timer NAT
**Timer quá ngắn:**
- Bảng NAT hết hạn trước khi nhận phản hồi → mất kết nối.

**Timer quá dài:**
- Chiếm dụng địa chỉ public không cần thiết.
→ Giải pháp: Điều chỉnh timer phù hợp (vd: mặc định 24 giờ cho NAT động).

### 4. Giải pháp tổng quát
**Với ACL:**
- Kiểm tra thứ tự rule, wildcard mask, và hướng áp dụng.
- Sử dụng lệnh show access-list để verify.

**Với NAT:**
- Xác định đúng loại NAT (tĩnh/động/PAT).
- Kiểm tra bảng NAT bằng lệnh show ip nat translations.

## Chương 7

### Mục đích:

- Hiểu triệu chứng, nguyên nhân và cách khắc phục sự cố ở tầng ứng dụng (HTTP, FTP, DNS, SMTP, v.v.).
- Nhận biết lỗi thông qua thông báo ứng dụng, log hệ thống.
- Áp dụng công cụ kiểm tra (ping, ACL, NAT, debug) để phân tích.

### 1. Các dịch vụ tầng ứng dụng phổ biến
- HTTP/HTTPS: Web browsing.
- FTP/TFTP: Truyền file.
- SMTP/POP/IMAP: Email.
- DNS: Phân giải tên miền.
- SNMP: Quản trị mạng.
- Telnet/SSH: Remote access.

### 2. Triệu chứng sự cố
- Hiệu suất thấp (vd: web chậm, email không gửi được).
- Thông báo lỗi ứng dụng (vd: "404 Not Found", "DNS resolution failed").
- Log hệ thống ghi nhận lỗi (vd: timeout, authentication failure).

### 3. Quy trình khắc phục
**Kiểm tra kết nối cơ bản:**
- Dùng ping đến gateway → Xác định lỗi ở tầng vật lý/mạng.

**Kiểm tra ACL/NAT:**
- Lệnh show access-list để phát hiện rule chặn dịch vụ.
- show ip nat translations kiểm tra bản dịch địa chỉ.

**Debug ứng dụng:**
- Dùng telnet <IP> <port> hoặc curl để test dịch vụ (vd: telnet 192.168.1.1 80 kiểm tra HTTP).
- Xem log server (vd: /var/log/apache2/error.log cho web server).

**Khôi phục cấu hình:**
- Rollback cấu hình nếu thay đổi gây lỗi.
- Ghi lại các bước đã thực hiện để tài liệu hóa.

### 4. Ví dụ điển hình
**Lỗi DNS:**
- Triệu chứng: Không phân giải được tên miền.
- Nguyên nhân: Cấu hình DNS server sai, ACL chặn cổng 53.
- Giải pháp: Kiểm tra nslookup, verify ACL.

**Lỗi FTP:**
- Triệu chứng: Không upload/download file.
- Nguyên nhân: Passive/Active mode không khớp, NAT không dịch cổng.
- Giải pháp: Cấu hình lại FTP client/server, kiểm tra NAT.

### 5. Công cụ hỗ trợ
- Network: ping, traceroute, netstat.
- Application: curl, telnet, Wireshark (bắt gói tin ứng dụng).
- Log: journalctl (Linux), Event Viewer (Windows).
