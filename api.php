<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "taichung_travel_db";

// 1. 嘗試連線至 MySQL
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "MySQL 連線失敗，請確認 XAMPP MySQL 已啟動。錯誤: " . $conn->connect_error]);
    exit;
}

// 設定連線編碼
$conn->set_charset("utf8mb4");

// 建立資料庫
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

// 連線至特定資料庫
$conn->select_db($dbname);

// 2. 建立資料表 spots
$table_sql = "CREATE TABLE IF NOT EXISTS `spots` (
    `id` VARCHAR(50) PRIMARY KEY,
    `category` VARCHAR(50) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `district` VARCHAR(50) NOT NULL,
    `intro` TEXT NOT NULL,
    `tags` TEXT NOT NULL,
    `featured` TINYINT(1) DEFAULT 0,
    `duration` VARCHAR(50) NOT NULL,
    `bestTime` VARCHAR(100) NOT NULL,
    `image` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($table_sql);

// 3. 種子資料檢查與自動初始化 (Seeding)
$check = $conn->query("SELECT COUNT(*) as count FROM `spots`");
$row = $check->fetch_assoc();
if ($row['count'] == 0) {
    // 預設 48 個景點資料 (內含游牧獨旅更新資訊)
    $default_spots = [
        // 自然風景 Nature
        [
            "id" => "n1", "category" => "nature", "name" => "高美濕地", "district" => "清水區",
            "intro" => "台灣最美夕陽，擁有豐富的潮間帶生態與壯觀風車陣，適合散步拍照。",
            "tags" => "#夕陽絕景,#生態保育,#網美必訪", "featured" => 1,
            "duration" => "2 小時", "bestTime" => "下午 (16:00 - 18:00)",
            "image" => "https://images.unsplash.com/photo-1543164912-70b09ba068f0?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n2", "category" => "nature", "name" => "大坑風景區", "district" => "北屯區",
            "intro" => "被譽為台中後花園，擁有 12 條不同難度的特色原木棧登山步道。",
            "tags" => "#森林浴,#登山健行,#戶外健身", "featured" => 0,
            "duration" => "2.5 小時", "bestTime" => "上午 (08:30 - 11:00)",
            "image" => "https://images.unsplash.com/photo-1542224566-6e85f2e6772f?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n3", "category" => "nature", "name" => "武陵農場", "district" => "和平區",
            "intro" => "四季皆美的高山農場，賞櫻花、賞落羽松的絕佳避暑與賞景勝地。",
            "tags" => "#高山景致,#季節限定,#適合全家", "featured" => 1,
            "duration" => "3 小時", "bestTime" => "上午 (09:00 - 12:00)",
            "image" => "https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n4", "category" => "nature", "name" => "望高寮夜景公園", "district" => "南屯區",
            "intro" => "擁有半圓形階梯式觀景台，是俯瞰大台中盆地百萬璀璨夜景的最佳去處。",
            "tags" => "#百萬夜景,#約會聖地,#免門票", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "晚上 (19:30 - 21:00)",
            "image" => "https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n5", "category" => "nature", "name" => "新社莊園古堡", "district" => "新社區",
            "intro" => "彷彿置身歐洲中古世紀，充滿異國風情的古堡、噴泉、石橋與湖畔。",
            "tags" => "#城堡拍照,#情侶約會,#攝影勝地", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "下午 (13:30 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n6", "category" => "nature", "name" => "大雪山國家森林遊樂區", "district" => "和平區",
            "intro" => "擁有豐富的高山森林生態，是觀賞巨木群、漫步雲海、看日出與賞鳥的避暑勝地。",
            "tags" => "#森林浴,#巨木群,#雲海日出", "featured" => 1,
            "duration" => "4 小時", "bestTime" => "上午 (09:00 - 13:00)",
            "image" => "https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n7", "category" => "nature", "name" => "谷關溫泉風景區", "district" => "和平區",
            "intro" => "聞名全台的溫泉山谷，群山環抱，擁有免費溫泉泡腳池、溫泉文化館與捎來吊橋步道。",
            "tags" => "#溫泉泡湯,#吊橋山景,#免費足湯", "featured" => 0,
            "duration" => "3 小時", "bestTime" => "下午 (14:00 - 17:00)",
            "image" => "https://images.unsplash.com/photo-1542224566-6e85f2e6772f?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n8", "category" => "nature", "name" => "八仙山國家森林遊樂區", "district" => "和平區",
            "intro" => "曾為台灣三大林場之一，擁有清澈冰涼的十文溪、茂密唯美的竹林步道與豐富的鳥類生態。",
            "tags" => "#溪流步道,#森林鐵道,#賞鳥勝地", "featured" => 0,
            "duration" => "3 小時", "bestTime" => "上午 (09:30 - 12:30)",
            "image" => "https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "n9", "category" => "nature", "name" => "麗水漁港", "district" => "龍井區",
            "intro" => "百年港口改建的藍白配色希臘風觀景台，是欣賞烏溪出海口日落與賞鳥的網美拍照聖地。",
            "tags" => "#希臘風情,#夕陽絕景,#情侶約會", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "下午 (16:30 - 18:00)",
            "image" => "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80"
        ],

        // 文化藝術 Culture
        [
            "id" => "c1", "category" => "culture", "name" => "國立台灣美術館", "district" => "西區",
            "intro" => "亞洲最大的美術館之一，擁有寬廣的戶外雕塑公園。館內設有安靜的圖書資料中心與閱覽室，並提供免費插座與自修座，是文藝愛好者安靜思考與獨旅的完美去處。",
            "tags" => "#藝術薰陶,#獨旅推薦,#免門票,#安靜閱讀", "featured" => 1,
            "duration" => "2 小時", "bestTime" => "上午 (10:00 - 12:00)",
            "image" => "https://images.unsplash.com/photo-1518998053401-a4149019dae6?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c2", "category" => "culture", "name" => "審計新村", "district" => "西區",
            "intro" => "省府時期老宿舍改造的青年文創聚落，充滿手創市集、風格雜貨與咖啡店。",
            "tags" => "#文青最愛,#手創市集,#網美必訪", "featured" => 1,
            "duration" => "1.5 小時", "bestTime" => "下午 (14:00 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1555529902-5261145633bf?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c3", "category" => "culture", "name" => "臺中國家歌劇院", "district" => "西屯區",
            "intro" => "國際大師伊東豊雄設計的「美聲涵洞」曲牆建築。館內設有許多安靜的休息角落、讀書空間與精選文創書店，適合獨自前來漫步、尋找寫作靈感與慢遊。",
            "tags" => "#大師建築,#獨旅推薦,#文創空間", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "下午 (13:00 - 14:30)",
            "image" => "https://images.unsplash.com/photo-1600607688969-a5bfcd646154?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c4", "category" => "culture", "name" => "彩虹眷村", "district" => "南屯區",
            "intro" => "彩虹爺爺一筆一畫打造的童趣彩繪眷村，色彩斑斕，充滿奇幻與正能量。",
            "tags" => "#拍照熱點,#傳統眷村,#彩繪藝術", "featured" => 0,
            "duration" => "1 小時", "bestTime" => "上午 (09:30 - 10:30)",
            "image" => "https://images.unsplash.com/photo-1513682121497-80211f36a790?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c5", "category" => "culture", "name" => "霧峰林家宮保第園區", "district" => "霧峰區",
            "intro" => "台灣保存最完整且精緻的清代官紳宅第，融合閩南與福州式建築風華。",
            "tags" => "#古蹟巡禮,#歷史建築,#專人導覽", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "上午 (10:00 - 12:00)",
            "image" => "https://images.unsplash.com/photo-1565019005963-c70ea970eb24?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c6", "category" => "culture", "name" => "台中州廳", "district" => "中區",
            "intro" => "日治時期落成的新古典主義風格官署建築，宏偉的馬薩式屋頂與紅色拱廊充滿歐式復古感。",
            "tags" => "#歷史古蹟,#巴洛克風,#國定古蹟", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "下午 (13:30 - 15:00)",
            "image" => "https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c7", "category" => "culture", "name" => "臺中市役所", "district" => "中區",
            "intro" => "百年歷史的經典純白巴洛克式磚石建築，擁有壯觀希臘式圓頂，現結合古蹟餐廳與藝文沙龍。",
            "tags" => "#百年古蹟,#白色洋樓,#老屋咖啡館", "featured" => 1,
            "duration" => "1.5 小時", "bestTime" => "下午 (14:00 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1555529902-5261145633bf?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c8", "category" => "culture", "name" => "道禾六藝文化館", "district" => "西區",
            "intro" => "日治時期舊刑務所演武場，保留了完好的日式木造建築群。清幽的庭園極適合個人漫步，亦可在日式茶堂內點一壺茶安靜品茗、沈澱心靈。",
            "tags" => "#演武場,#日式庭園,#獨旅推薦,#茶道文化", "featured" => 1,
            "duration" => "1.5 小時", "bestTime" => "下午 (15:00 - 16:30)",
            "image" => "https://images.unsplash.com/photo-1528164344705-47542687000d?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "c9", "category" => "culture", "name" => "聚奎居", "district" => "烏日區",
            "intro" => "隱身在烏日的精緻富商巴洛克洋樓古蹟，氣派的三合院結構配上唯美拱型長廊，是旗袍寫真熱門點。",
            "tags" => "#巴洛克迴廊,#古物展覽,#拍照景點", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "下午 (13:00 - 14:30)",
            "image" => "https://images.unsplash.com/photo-1565019005963-c70ea970eb24?auto=format&fit=crop&w=600&q=80"
        ],

        // 美食市集 Food
        [
            "id" => "f1", "category" => "food", "name" => "逢甲夜市", "district" => "西屯區",
            "intro" => "全台規模最盛大的觀光夜市之一，是許多創意台灣小吃的搖籃與美食天堂。",
            "tags" => "#美食天堂,#小吃名單,#宵夜首選", "featured" => 1,
            "duration" => "2 小時", "bestTime" => "晚上 (18:00 - 20:00)",
            "image" => "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f2", "category" => "food", "name" => "第四信用合作社", "district" => "中區",
            "intro" => "宮原眼科姐妹店，由老舊銀行改建，保留金庫大門並販售特製冰淇淋與點心。",
            "tags" => "#古蹟吃冰,#老屋活化,#奢華復古", "featured" => 1,
            "duration" => "1.25 小時", "bestTime" => "下午 (14:30 - 15:45)",
            "image" => "https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f3", "category" => "food", "name" => "旱溪夜市", "district" => "東區",
            "intro" => "台中在地人最常逛的排隊夜市，攤位規劃井然有序，重複性極低且有眾多神級小吃。",
            "tags" => "#在地最愛,#排隊美食,#週二四五六營業", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "晚上 (18:30 - 20:30)",
            "image" => "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f4", "category" => "food", "name" => "台中第二市場", "district" => "中區",
            "intro" => "百年歷史的放射狀紅磚市集，隱藏超人氣滷肉飯、菜頭粿與老牌紅茶等小吃。",
            "tags" => "#百年市場,#台式早午餐,#老字號攤商", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "中午 (11:00 - 12:30)",
            "image" => "https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f5", "category" => "food", "name" => "勤美誠品綠園道", "district" => "西區",
            "intro" => "結合大片市民廣場草皮與萬株植生牆的商場，周邊有豐富文青小店與美味餐廳。",
            "tags" => "#城市野餐,#風格餐廳,#假日市集", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "下午 (15:00 - 17:00)",
            "image" => "https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f6", "category" => "food", "name" => "有純咖啡廳 woosooncoffeeshop", "district" => "中區",
            "intro" => "隱身在綠川東街旁老宅巷弄的復古咖啡廳。店內設有多個插座與安靜的一人桌，是不限時且適合遠距工作與閱讀的舒適空間。",
            "tags" => "#老宅咖啡,#數位游牧,#不限時咖啡廳,#提供插座", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "下午 (14:00 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f7", "category" => "food", "name" => "蟋風咖啡 The Cricket's Wind", "district" => "西區",
            "intro" => "隱密而恬靜的植物風老屋咖啡館。店內充滿復古風情與綠意，提供充足插座與舒適的個人座，是不限時的數位游牧與獨旅極佳去處。",
            "tags" => "#植物風老宅,#數位游牧,#不限時咖啡廳,#獨旅推薦", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "下午 (13:30 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f8", "category" => "food", "name" => "喫茶 Sénmi", "district" => "中區",
            "intro" => "藏身於中山路歷史老街屋五樓的古董日式喫茶店，以其絕美光影、古物收藏與人氣焦糖布丁聞名。",
            "tags" => "#日式喫茶,#老宅五樓,#人氣布丁", "featured" => 1,
            "duration" => "1.5 小時", "bestTime" => "下午 (14:00 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f9", "category" => "food", "name" => "巴倫司康 Baron Scones 臺中店", "district" => "西區",
            "intro" => "來自嘉義的知名司康專賣店，台中店座落於民權路幽靜巷弄內，外酥內軟的司康搭配自製鮮奶油抹醬令人驚豔。",
            "tags" => "#司康專賣,#老宅下午茶,#人氣甜點", "featured" => 1,
            "duration" => "1.25 小時", "bestTime" => "下午 (14:30 - 15:45)",
            "image" => "https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f10", "category" => "food", "name" => "松日咖啡", "district" => "北屯區",
            "intro" => "松竹捷運站附近的質感咖啡館，空間寬敞明亮。多數座位提供插座，且設有適合專注工作的一人桌，不限制用餐時間。",
            "tags" => "#數位游牧,#提供插座,#不限時咖啡廳,#一人桌友善", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "下午 (14:00 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f11", "category" => "food", "name" => "Paulie the Rat Cannoli", "district" => "南區",
            "intro" => "專賣義大利西西里傳統甜點 Cannoli (卡諾里卷) 的老宅風格鋪，外皮香脆，現擠水牛奶起司內餡綿密濃郁。",
            "tags" => "#卡諾里卷,#西西里甜點,#義式手工", "featured" => 0,
            "duration" => "1 小時", "bestTime" => "下午 (15:00 - 16:00)",
            "image" => "https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f12", "category" => "food", "name" => "法希諾 Fascino", "district" => "東區",
            "intro" => "位於東區建成路上的高質感舒芙蕾名店，現點現烤的法式舒芙蕾厚鬆餅如雲朵般輕盈柔嫩。",
            "tags" => "#舒芙蕾鬆餅,#法式下午茶,#精緻甜品", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "下午 (13:30 - 15:00)",
            "image" => "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f13", "category" => "food", "name" => "Bagel Expresso 貝果咖啡", "district" => "西屯區",
            "intro" => "逢甲公園旁的質感咖啡館，提供每日現烤多種口味的 Q 彈手工貝果、抹醬以及單品手沖咖啡。",
            "tags" => "#手工貝果,#逢甲早午餐,#手沖精品", "featured" => 0,
            "duration" => "1.25 小時", "bestTime" => "上午 (09:30 - 10:45)",
            "image" => "https://images.unsplash.com/photo-1541532713592-79a0317b6b77?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f14", "category" => "food", "name" => "居無定所 Homeless 早午餐 & 酒食", "district" => "西區",
            "intro" => "白天是販售精緻大拼盤早午餐與單品咖啡的文青店，夜間則化身為充滿復古氛圍的深夜食堂酒肆。",
            "tags" => "#老宅餐酒館,#雙重氛圍,#日式酒食", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "晚上 (18:30 - 20:30)",
            "image" => "https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f15", "category" => "food", "name" => "樹兒早午餐 La Banana", "district" => "西區",
            "intro" => "科博館周邊超人氣老字號早午餐，主打自家發酵烘焙的天然手作小圓麵包與美式蛋捲拼盤。",
            "tags" => "#手作小圓麵包,#老字號早午餐,#高性價比", "featured" => 1,
            "duration" => "1.5 小時", "bestTime" => "上午 (10:00 - 11:30)",
            "image" => "https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f16", "category" => "food", "name" => "黝脈咖啡 Yourmind coffee", "district" => "南區",
            "intro" => "由百年復古蔘藥行改建而成的工業風咖啡實驗室，擺滿各式古董儀器與烘豆機，提供充滿儀式感的手沖體驗。",
            "tags" => "#百年中藥行,#咖啡實驗室,#古董器具", "featured" => 1,
            "duration" => "1.5 小時", "bestTime" => "下午 (14:00 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1507133750040-4a8f57021571?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f17", "category" => "food", "name" => "覓靚 mijin", "district" => "中區",
            "intro" => "中區歷史街區極隱密的深夜咖啡廳。氣氛寧靜，提供插座與舒適一人桌，非常適合夜貓子工作、閱讀與享受獨處時光。",
            "tags" => "#深夜咖啡廳,#數位游牧,#提供插座,#獨旅推薦", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "晚上 (20:00 - 21:30)",
            "image" => "https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f18", "category" => "food", "name" => "宮原眼科", "district" => "中區",
            "intro" => "早期眼科醫院改造的霍格華茲魔法風伴手禮名店，以巴洛克歷史大廳與配料超澎湃的巨無霸冰淇淋爆紅。",
            "tags" => "#霍格華茲風,#人氣冰淇淋,#老屋活化", "featured" => 1,
            "duration" => "1.25 小時", "bestTime" => "下午 (13:00 - 14:15)",
            "image" => "https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f19", "category" => "food", "name" => "一中街商圈", "district" => "北區",
            "intro" => "鄰近多所大學中學的超熱門學生商圈，集結平價時尚服飾、超大雞排、豐仁冰與各式創意夜市小吃。",
            "tags" => "#學生夜市,#平價服飾,#夜市小吃", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "晚上 (17:30 - 19:30)",
            "image" => "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f20", "category" => "food", "name" => "忠孝路夜市", "district" => "南區",
            "intro" => "以老字號台灣傳統美食聞名的民有路夜市，排骨飯、烤肉、蚵仔麵線等特色小吃是在地老饕的最愛宵夜場。",
            "tags" => "#傳統美食,#在地老饕,#宵夜首選", "featured" => 0,
            "duration" => "1.5 小時", "bestTime" => "晚上 (18:30 - 20:00)",
            "image" => "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "f21", "category" => "food", "name" => "金典第六市場", "district" => "西區",
            "intro" => "全台首創進駐百貨商場的現代文青風格傳統菜市場，有舒適冷氣且乾淨美觀，販售當季蔬果與特色熱食。",
            "tags" => "#文青市場,#室內冷氣,#台灣美食", "featured" => 0,
            "duration" => "1.25 小時", "bestTime" => "中午 (11:30 - 12:45)",
            "image" => "https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80"
        ],

        // 親子休閒 Family
        [
            "id" => "p1", "category" => "family", "name" => "國立自然科學博物館", "district" => "北區",
            "intro" => "擁有專屬機械巨型恐龍、立體劇場以及科學與自然奧秘的互動式展間，寓教於樂。",
            "tags" => "#恐龍迷必去,#室內景點,#科學探索", "featured" => 1,
            "duration" => "3 小時", "bestTime" => "上午 (09:00 - 12:00)",
            "image" => "https://images.unsplash.com/photo-1566127444979-b3d2b654e3d7?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p2", "category" => "family", "name" => "秋紅谷景觀生態公園", "district" => "西屯區",
            "intro" => "城市中獨特的下凹式生態公園，美麗湖泊配上景觀木棧道，適合親子散步與餵魚。",
            "tags" => "#城市綠洲,#散步休憩,#親子餵魚", "featured" => 0,
            "duration" => "1 小時", "bestTime" => "晚上 (18:30 - 19:30)",
            "image" => "https://images.unsplash.com/photo-1519331379826-f10be5486c6f?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p3", "category" => "family", "name" => "麗寶樂園渡假區", "district" => "后里區",
            "intro" => "全台最大複合式渡假區，結合探索世界、馬拉灣水陸樂園、麗寶 Outlet 與巨大摩天輪。",
            "tags" => "#主題樂園,#購物血拼,#親子放電", "featured" => 1,
            "duration" => "4 小時", "bestTime" => "上午 (10:00 - 14:00)",
            "image" => "https://images.unsplash.com/photo-1513002741517-fdb9e2a85e49?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p4", "category" => "family", "name" => "東豐自行車綠廊", "district" => "豐原區",
            "intro" => "廢棄舊鐵道改建的封閉式自行車專用道，平緩好騎且綠樹成蔭，極適合親子一同騎單車。",
            "tags" => "#鐵馬綠廊,#戶外休閒,#親子單車", "featured" => 0,
            "duration" => "2.5 小時", "bestTime" => "下午 (14:30 - 17:00)",
            "image" => "https://images.unsplash.com/photo-1471506480208-91b3a4cc78be?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p5", "category" => "family", "name" => "木匠兄妹木工房", "district" => "后里區",
            "intro" => "傳統木工廠轉型為文創體驗館，提供多種趣味木作手工 DIY 體驗課程，雨天備案首選。",
            "tags" => "#木作DIY,#創意體驗,#室內手作", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "下午 (13:30 - 15:30)",
            "image" => "https://images.unsplash.com/photo-1536640712-4d4c36ff0e4e?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p6", "category" => "family", "name" => "后豐鐵馬道", "district" => "后里區",
            "intro" => "沿廢舊鐵道興建，騎乘自行車穿梭於復古幽靜的「九號隧道」與氣勢磅礴的花梁鋼橋，飽覽溪谷風光。",
            "tags" => "#鋼橋隧道,#親子單車,#戶外鐵馬", "featured" => 1,
            "duration" => "2.5 小時", "bestTime" => "下午 (14:30 - 17:00)",
            "image" => "https://images.unsplash.com/photo-1471506480208-91b3a4cc78be?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p7", "category" => "family", "name" => "寶熊漁樂碼頭", "district" => "潭子區",
            "intro" => "全球首創釣魚主題觀光工廠，擁有巨無霸旋轉釣魚機、虛擬釣魚模擬器與海洋環境教育館。",
            "tags" => "#釣魚工廠,#巨型釣魚機,#互動體驗", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "上午 (10:00 - 12:00)",
            "image" => "https://images.unsplash.com/photo-1536640712-4d4c36ff0e4e?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p8", "category" => "family", "name" => "台中幻覺博物館", "district" => "西區",
            "intro" => "利用光影鏡面與科學原理創造極度視覺錯錯的展館，提供充滿趣味的搞怪拍照與邏輯解謎遊戲。",
            "tags" => "#視覺錯錯,#搞怪拍照,#腦力解謎", "featured" => 1,
            "duration" => "1.5 小時", "bestTime" => "下午 (13:30 - 15:00)",
            "image" => "https://images.unsplash.com/photo-1566127444979-b3d2b654e3d7?auto=format&fit=crop&w=600&q=80"
        ],
        [
            "id" => "p9", "category" => "family", "name" => "鞋寶玩創館", "district" => "西屯區",
            "intro" => "展示台灣製鞋輝煌歷史的觀光工廠，擁有大草皮與吸睛巨型紅高跟鞋地標，並提供鞋款蝶古巴特 DIY。",
            "tags" => "#手工鞋DIY,#巨型高跟鞋,#觀光工廠", "featured" => 0,
            "duration" => "2 小時", "bestTime" => "上午 (10:30 - 12:30)",
            "image" => "https://images.unsplash.com/photo-1566127444979-b3d2b654e3d7?auto=format&fit=crop&w=600&q=80"
        ]
    ];

    // 批量寫入資料庫
    $stmt = $conn->prepare("INSERT INTO `spots` (`id`, `category`, `name`, `district`, `intro`, `tags`, `featured`, `duration`, `bestTime`, `image`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($default_spots as $spot) {
        $stmt->bind_param(
            "ssssssisss", 
            $spot['id'], 
            $spot['category'], 
            $spot['name'], 
            $spot['district'], 
            $spot['intro'], 
            $spot['tags'], 
            $spot['featured'], 
            $spot['duration'], 
            $spot['bestTime'], 
            $spot['image']
        );
        $stmt->execute();
    }
    $stmt->close();
}

// 4. API 路由與請求處理

// GET: 撈取所有景點
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM `spots`");
    $spots = [];
    while ($row = $result->fetch_assoc()) {
        // 將 featured 轉為 boolean
        $row['featured'] = (bool)$row['featured'];
        // 將 tags 字串轉回陣列 (與前台相容)
        $row['tags'] = explode(',', $row['tags']);
        $spots[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $spots]);
    exit;
}

// POST: 上傳新景點與照片
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'] ?? '';
    $name = $_POST['name'] ?? '';
    $district = $_POST['district'] ?? '';
    $intro = $_POST['intro'] ?? '';
    $tags = $_POST['tags'] ?? ''; // 前台以逗號或空格分隔的標籤
    $duration = $_POST['duration'] ?? '2 小時';
    $bestTime = $_POST['bestTime'] ?? '全天皆宜';
    
    // 參數防呆
    if (empty($category) || empty($name) || empty($district) || empty($intro)) {
        echo json_encode(["status" => "error", "message" => "缺少必要欄位！"]);
        exit;
    }

    // 產生唯一 ID
    $prefix = substr($category, 0, 1);
    $unique_id = $prefix . '_' . uniqid();

    // 處理圖片上傳
    $image_url = "https://images.unsplash.com/photo-1566127444979-b3d2b654e3d7?auto=format&fit=crop&w=600&q=80"; // 預設備份圖片
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $upload_dir = 'uploads/';

        // 建立上傳資料夾
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // 生成具備時間戳記的檔案名稱避免重複
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = time() . '_' . md5(uniqid()) . '.' . $ext;
        $dest_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $dest_path)) {
            $image_url = $destPath = $dest_path; // 儲存本機相對路徑 (例如: uploads/17123456_abc.jpg)
        }
    }

    // 將標籤整理成逗號分隔格式 (格式化前後的 # 符號)
    $clean_tags = implode(',', array_filter(array_map('trim', explode(',', $tags))));

    // 寫入資料庫
    $stmt = $conn->prepare("INSERT INTO `spots` (`id`, `category`, `name`, `district`, `intro`, `tags`, `featured`, `duration`, `bestTime`, `image`) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $unique_id, $category, $name, $district, $intro, $clean_tags, $duration, $bestTime, $image_url);
    
    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "景點新增成功！",
            "data" => [
                "id" => $unique_id,
                "name" => $name,
                "image" => $image_url
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "寫入資料庫失敗，請重試。錯誤: " . $conn->error]);
    }
    $stmt->close();
    exit;
}

$conn->close();
?>