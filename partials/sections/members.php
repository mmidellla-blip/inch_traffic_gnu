<?php
if (!defined('_GNUBOARD_')) {
	exit;
}
$dj_base = rtrim(defined('LANDING_LIVE_URL') ? LANDING_LIVE_URL : 'https://trafficdrinking-law-dongju.com', '/');
$dj_h = htmlspecialchars($dj_base, ENT_QUOTES, 'UTF-8');
$e = static function ($s) {
	return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
};

/**
 * 공식 사이트 lawyer 슬라이더와 동일 순서·문구. 사진은 이 사이트에 올린 사본(images/main/main-members, 370×490 WebP)을 쓴다.
 * 공식 사이트 사진은 교체할 때마다 파일명이 바뀌므로 직접 불러오지 않는다. 퇴사자는 이 목록에서 뺀다.
 * https://trafficdrinking-law-dongju.com/page/lawyer.php?me_code=1020
 */
$members_static = array(
	array(
		'name' => '김용빈', 'headline' => '총괄변호사',
		'label' => "前 서울고등법원 부장판사\n음주운전사건 총괄변호사",
		'img' => '/images/main/main-members/KimYongbin.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=61',
		'lines' => array('·前 춘천지방법원장(서울고등법원 부장판사 겸임)', '·前 서울중앙지방법원 부장판사', '·前 사법연수원장'),
	),
	array(
		'name' => '박동진', 'headline' => '총괄변호사',
		'label' => "前 서울중앙지검 부장검사\n음주운전사건 총괄변호사",
		'img' => '/images/main/main-members/ParkDongjin.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=32',
		'lines' => array('·前 서울중앙지방검찰청 부장검사', '·前 원주·진주·경주지청장', '·前 부산지방검찰청 부장검사'),
	),
	array(
		'name' => '이세환', 'headline' => '대표변호사',
		'label' => "대한변협 형사전문변호사\n음주운전사건 책임변호사",
		'img' => '/images/main/main-members/LeeSehwan.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=1',
		'lines' => array('·수원남부경찰서 수사민원상담변호사', '·前 대법원 국선변호인', '·前 대한변호사협회 대의원'),
	),
	array(
		'name' => '조원진', 'headline' => '변호사',
		'label' => "대한변협 형사전문변호사\n군인·공무원음주운전 책임변호사",
		'img' => '/images/main/main-members/JoWonjin.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=2',
		'alt' => '조원진 음주운전 전문 변호사 프로필',
		'lines' => array('·인천광역시의회 법률·입법 고문변호사', '·前 국가정보원(NIS) 기획조정실 변호사', '·前 해군본부 국선변호인'),
	),
	array(
		'name' => '김윤서', 'headline' => '변호사',
		'label' => "대한변협 형사전문변호사\n음주운전교통사고 책임변호사",
		'img' => '/images/main/main-members/KimYunseo.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=5',
		'lines' => array('·前 안양시청의회(안양시의회) 입법 전문위원', '·前 한국법제연구원', '·前 고려대학교 법학연구원(형사법)'),
	),
	array(
		'name' => '오서진', 'headline' => '변호사',
		'label' => "대한변협 행정전문변호사\n행정심판 ·행정소송 책임변호사",
		'img' => '/images/main/main-members/OhSeojin.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=4',
		'lines' => array('·前 서울중앙지방법원 외부조정센터 조정위원', '·인천광역시상담지원자문위원회 위원', '·인천광역시 미추홀구 인사위원회 위원'),
	),
	array(
		'name' => '이세진', 'headline' => '변호사',
		'label' => "형사·민사사건 변호사\n음주운전손해배상 책임변호사",
		'img' => '/images/main/main-members/LeeSejin.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=3',
		'lines' => array('·前 대한변호사협회 대의원', '·前 대법원 국선변호인', '·수원지방검찰청 피해자 국선변호사'),
	),
	array(
		'name' => '김리아', 'headline' => '변호사',
		'label' => "前 서울고등법원 재판연구원\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/KimRia.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=63',
		'lines' => array('·前 서울고등법원 재판연구원(성폭력, 상사기업, 건설 전담)', '·前 이화여자대학교 법학전문대학원 특임교수', '·前 법무법인 세종 송무그룹 회사분쟁팀'),
	),
	array(
		'name' => '박기화', 'headline' => '변호사',
		'label' => "대한변협 형사전문변호사\n음주운전교통사고 대응",
		'img' => '/images/main/main-members/ParkGihwa.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=40',
		'lines' => array('·대법원 국선변호인', '·한림대 평촌성심병원 IRB 위원', '·서울지방변호사협회 권익복지위원회 위원'),
	),
	array(
		'name' => '김민선', 'headline' => '변호사',
		'label' => "대한변협 형사전문변호사\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/KimMinseon.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=36',
		'lines' => array('·前 국방부 사무관', '·前 인천광역시교육청 변호사', '·前 국립대학법인 인천대학교 변호사'),
	),
	array(
		'name' => '강유정', 'headline' => '변호사',
		'label' => "대한변호사협회 형사전문변호사\n군인·공무원 음주운전 대응",
		'img' => '/images/main/main-members/KangYujeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=37',
		'lines' => array('·前 육군 제8군단, 제7군단 법무실 군검사', '·前 육군 항공사령부 군검사 및 징계장교', '·前 육군 검찰단 경기지역보통검찰부 25검찰대장'),
	),
	array(
		'name' => '박연경', 'headline' => '변호사',
		'label' => "前 군검사\n군인·공무원 음주운전 대응",
		'img' => '/images/main/main-members/ParkYeongyeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=53',
		'lines' => array('·前 육군본부 검찰부 수사/공판 군검사', '·前 육군검찰단 21검찰대 검찰대장(군검사)', '·前 육군미사일전략사령부 법무실장'),
	),
	array(
		'name' => '김용진', 'headline' => '변호사',
		'label' => "대법원 국선변호인\n음주운전 면허취소 구제 대응",
		'img' => '/images/main/main-members/KimYongjin.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=31',
		'lines' => array('·前 법무부 행정소송과 법무관', '·前 대전고등검찰청 법무관', '·前 부산고등검찰청 법무관'),
	),
	array(
		'name' => '기정환', 'headline' => '변호사',
		'label' => "前 광주경찰청\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/GiJeonghwan.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=27',
		'lines' => array('·前 광주경찰청', '·前 경찰 실무수습'),
	),
	array(
		'name' => '이인아', 'headline' => '변호사',
		'label' => "대한변호사협회 형사전문변호사\n음주운전교통사고 대응",
		'img' => '/images/main/main-members/LeeIna.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=35',
		'lines' => array('·前 법무부 국가소송과'),
	),
	array(
		'name' => '권희영', 'headline' => '변호사',
		'label' => "대법원 국선변호인\n음주운전 면허취소 구제 대응",
		'img' => '/images/main/main-members/KwonHeeyeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=26',
		'lines' => array('·서울북부지방법원 국선변호인', '·국민권익위원회 전문상담위원'),
	),
	array(
		'name' => '박은경', 'headline' => '변호사',
		'label' => "現 성동구 공직자윤리위원회 위원\n음주운전 면허취소 구제 대응",
		'img' => '/images/main/main-members/ParkEungyeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=42',
		'lines' => array('·前 신용회복위원회', '·前 서울특별시 공익변호사', '·前 서울지방변호사회 ESG 특별위원회 자문위원'),
	),
	array(
		'name' => '이창엽', 'headline' => '변호사',
		'label' => '음주운전수사 및 재판 대응',
		'img' => '/images/main/main-members/LeeChangyeop.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=54',
		'lines' => array('·서울대학교 법과대학 졸업(우등졸업)'),
	),
	array(
		'name' => '권효경', 'headline' => '변호사',
		'label' => "前 메트라이프생명보험 법무팀\n음주운전교통사고 대응",
		'img' => '/images/main/main-members/KwonHyogyeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=25',
		'lines' => array('·前 서울동부지방법원 실무수습', '·前 대한민국 국회 실무수습', '·前 시청자미디어재단 미디어진흥부'),
	),
	array(
		'name' => '김민정', 'headline' => '변호사',
		'label' => "대한변호사협회 형사전문변호사\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/KimMinjeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=8',
		'lines' => array('·現 대법원국선변호인', '·前 법무부 국가소송과 실무수습'),
	),
	array(
		'name' => '장민지', 'headline' => '변호사',
		'label' => "법무부장관상 수상\n음주운전 면허취소 구제 대응",
		'img' => '/images/main/main-members/JangMinji.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=64',
		'lines' => array('·법무부장관상 수상', '·前 서울중앙지방법원 실무수습'),
	),
	array(
		'name' => '정주은', 'headline' => '변호사',
		'label' => "경찰 실무실습\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/JeongJueun.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=23',
		'lines' => array('·법무부 서울서부보호관찰소 보호관찰위원', '·기획재정부 협동조합정책심의위원회 민간위원', '·서울지방변호사회 여성변호사특별위원회 위원'),
	),
	array(
		'name' => '이정원', 'headline' => '변호사',
		'label' => '음주운전 면허취소 구제 대응',
		'img' => '/images/main/main-members/LeeJeongwon.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=48',
		'lines' => array('·前 전주지방법원 실무수습', '·前 헌법재판소 재판연구원 실무수습'),
	),
	array(
		'name' => '민혜영', 'headline' => '변호사',
		'label' => '음주운전교통사고 대응',
		'img' => '/images/main/main-members/MinHyeyeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=57',
		'lines' => array('·과학고, 카이스트 졸업', '·前 초록우산 어린이재단 대구지역본부 자문 변호사', '·The Asian Postgraduate Course on Victimology and Victim Assistance'),
	),
	array(
		'name' => '오제혁', 'headline' => '변호사',
		'label' => '음주운전수사 및 재판 대응',
		'img' => '/images/main/main-members/OhJehyeok.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=55',
		'lines' => array(),
	),
	array(
		'name' => '고지수', 'headline' => '변호사',
		'label' => "서울북부지검/서울남부지방법원 실무수습\n외국인음주운전 대응",
		'img' => '/images/main/main-members/GoJisu.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=56',
		'lines' => array('·English & French Available'),
	),
	array(
		'name' => '나은지', 'headline' => '변호사',
		'label' => '외국인음주운전 대응',
		'img' => '/images/main/main-members/NaEunji.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=50',
		'lines' => array('·English Available'),
	),
	array(
		'name' => '조선정', 'headline' => '변호사',
		'label' => '음주운전교통사고 대응',
		'img' => '/images/main/main-members/JoSeonjeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=22',
		'lines' => array(),
	),
	array(
		'name' => '천현진', 'headline' => '변호사',
		'label' => '음주운전 면허취소 대응',
		'img' => '/images/main/main-members/CheonHyeonjin.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=47',
		'lines' => array(),
	),
	array(
		'name' => '한채영', 'headline' => '변호사',
		'label' => '음주운전수사 및 재판 대응',
		'img' => '/images/main/main-members/HanChaeyeong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=49',
		'lines' => array(),
	),
	array(
		'name' => '김성연', 'headline' => '변호사',
		'label' => '음주운전교통사고 대응',
		'img' => '/images/main/main-members/KimSeongyeon.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=60',
		'lines' => array(),
	),
	array(
		'name' => '조선익', 'headline' => '수석 행정사',
		'label' => "前 대한 병원행정사협회 군진회장\n군인·공무원음주운전 대응",
		'img' => '/images/main/main-members/JoSeonik.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=14',
		'lines' => array('·前 육군대령', '·前 육군 전역(의가사) 심사위원장'),
	),
	array(
		'name' => '임웅수', 'headline' => '형사팀장∙행정사',
		'label' => "前 안산상록경찰서 강력팀장\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/LimWoongsoo.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=59',
		'lines' => array('·前 경찰청 전임(전문)수사관', '·前 군포·양평경찰서 수사계장'),
	),
	array(
		'name' => '박상우', 'headline' => '형사팀장∙행정사',
		'label' => "前 서울서부경찰서 강력팀(형사강력계) 수사관\n음주운전교통사고 대응",
		'img' => '/images/main/main-members/ParkSangwoo.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=43',
		'lines' => array('·前 일산고양경찰서 여청계 수사관', '·前 서울지방경찰서 7기동대 팀장'),
	),
	array(
		'name' => '손흥종', 'headline' => '행정사',
		'label' => "前 LG 전자·KT 근무\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/SonHeungjong.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=58',
		'lines' => array('·前 인천시 서부교육지원청 교육행정공무원', '·前 인천시 미추홀구 일반행정공무원'),
	),
	array(
		'name' => '정재선', 'headline' => '상담실장∙행정사',
		'label' => "손해보험설계사·생명보험설계사 자격\n음주운전교통사고 대응",
		'img' => '/images/main/main-members/JeongJaeseon.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=52',
		'lines' => array('·前 IBM Korea 오퍼레이션 매니저(차장)', '·前 현대해상화재보험 근무', '·前 Apple Korea'),
	),
	array(
		'name' => '김동윤', 'headline' => '행정사',
		'label' => "행정사·가맹거래사 국가전문자격\n음주운전 면허취소 구제 대응",
		'img' => '/images/main/main-members/KimDongyoon.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=46',
		'lines' => array('·前 경기도남부경찰청 사이버수사 누리캅스 위촉', '·前 고용노동부 고용노동혁신 국민자문단 위원', '·前 국민권익위원회 국민참여모니터단 단원'),
	),
	array(
		'name' => '김태희', 'headline' => '행정사',
		'label' => "행정사 국가전문자격\n음주운전수사 및 재판 대응",
		'img' => '/images/main/main-members/KimTaehee.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=29',
		'lines' => array('·대한행정사회 정회원', '·대한행정사회 수원특례시 지회원', '·경기도 수원특례시 모니터단 단원'),
	),
	array(
		'name' => '허준', 'headline' => '행정사',
		'label' => "행정사 국가전문자격\n음주운전 면허취소 구제 대응",
		'img' => '/images/main/main-members/HeoJun.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=44',
		'lines' => array(),
	),
	array(
		'name' => '황병렬', 'headline' => '자문위원∙행정사',
		'label' => '',
		'img' => '/images/main/main-members/HwangByeongryeol.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=45',
		'lines' => array('·前 화성오산교육지원청 교권보호심의위원회 위원', '·경기도·강원도·울산·한국교원대 등 다수 강연'),
	),
	array(
		'name' => '김홍실', 'headline' => '상담실장',
		'label' => "前 재한중국인법학회 이사\n외국인음주운전 대응",
		'img' => '/images/main/main-members/KimHongsil.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=62',
		'lines' => array('·Chinese available', '·서울중앙지방법원 통번역인'),
	),
	array(
		'name' => '이형수', 'headline' => '고문위원',
		'label' => '',
		'img' => '/images/main/main-members/LeeHyeongsu.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=15',
		'lines' => array('·前 외환은행 Global Market 및 Treasury 자금시장본부장', '·前 외환선물(주) 대표이사'),
	),
	array(
		'name' => '오상기', 'headline' => '고문위원',
		'label' => '',
		'img' => '/images/main/main-members/OhSanggi.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=16',
		'lines' => array('·前 인천광역시 남동구 선거관리위원회 부위원장', '·前 인천광역시 남동경찰서 행정발전위원회 위원'),
	),
	array(
		'name' => '변인화', 'headline' => '고문위원',
		'label' => '',
		'img' => '/images/main/main-members/ByeonInhwa.webp',
		'url' => '/page/lawyer_view.php?me_code=1020&wr_id=17',
		'lines' => array('·前 학교운영위원회 교사대표 위원 역임', '·前 학생생활지도부(현 학교폭력담당) 및 선도위원'),
	),
);
?>
<!-- 메인페이지 : 구성원 (공식 사이트 lawyer 슬라이더와 동일) -->
<section class="section main-members">
	<div class="inner">
		<section class="member-list">
			<div class="tit">
				<header class="section-head svc-title">
					<h2 class="title-h2 svc-main-heading">음주운전 변호사 · 교통사고 변호사</h2>
					<p class="title-sub">서울·수원·인천을 아우르는 음주운전·교통사고 전문 변호사들이 TF로 구성됩니다.</p>
				</header>
			</div>
			<div class="slider-container">
				<button class="slider-nav prev" aria-label="Previous Slide"><</button>
				<button class="slider-nav next" aria-label="Next Slide">></button>
				<div class="slider-wrapper">
					<?php foreach ($members_static as $m) {
						$label = isset($m['label']) ? $m['label'] : '';
						$lines = isset($m['lines']) && is_array($m['lines']) ? $m['lines'] : array();
						?>
						<div class="slider-item">
							<a href="<?php echo $dj_h . $e(isset($m['url']) ? $m['url'] : '/'); ?>">
								<div class="img-wrap">
									<img src="<?php echo $e($m['img']); ?>" alt="<?php echo $e(isset($m['alt']) ? $m['alt'] : ($m['name'] . ' 프로필')); ?>" width="300" height="360" loading="lazy">
									<?php if ($label !== '') { ?>
									<span class="label"><?php echo nl2br($e($label)); ?></span>
									<?php } ?>
								</div>
								<div class="txt-wrap">
									<span class="member-card-txt"><strong><?php echo $e($m['name']); ?></strong> <?php echo $e(isset($m['headline']) ? $m['headline'] : '변호사'); ?><?php
									foreach ($lines as $line) {
										echo '<br>' . $e($line);
									}
									?></span>
								</div>
							</a>
						</div>
					<?php } ?>
				</div>
			</div>
		</section>
	</div>
</section>
<!-- // 메인페이지 : 구성원 -->
