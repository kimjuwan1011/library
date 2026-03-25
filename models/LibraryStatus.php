<?php
class LibraryStatus {
    private $pdo;

    private $regionSvgMap = array(
        '서울특별시' => 'KR-11',
        '부산광역시' => 'KR-26',
        '대구광역시' => 'KR-27',
        '인천광역시' => 'KR-28',
        '광주광역시' => 'KR-29',
        '대전광역시' => 'KR-30',
        '울산광역시' => 'KR-31',
        '세종특별자치시' => 'KR-50',
        '경기도' => 'KR-41',
        '강원특별자치도' => 'KR-42',
        '충청북도' => 'KR-43',
        '충청남도' => 'KR-44',
        '전북특별자치도' => 'KR-45',
        '전라남도' => 'KR-46',
        '경상북도' => 'KR-47',
        '경상남도' => 'KR-48',
        '제주특별자치도' => 'KR-49'
    );

    private $regionMarkerPositions = array(
        '서울특별시' => array('left' => '35.6%', 'top' => '18.7%'),
        '인천광역시' => array('left' => '27.6%', 'top' => '29.1%'),
        '경기도' => array('left' => '38.8%', 'top' => '23.1%'),
        '강원특별자치도' => array('left' => '64.1%', 'top' => '20.6%'),
        '충청남도' => array('left' => '30.5%', 'top' => '38.5%'),
        '세종특별자치시' => array('left' => '37.5%', 'top' => '40.5%'),
        '대전광역시' => array('left' => '41.5%', 'top' => '44.5%'),
        '충청북도' => array('left' => '51.5%', 'top' => '34.5%'),
        '경상북도' => array('left' => '72.5%', 'top' => '41.5%'),
        '대구광역시' => array('left' => '65.5%', 'top' => '56%'),
        '전북특별자치도' => array('left' => '30.5%', 'top' => '53%'),
        '전라남도' => array('left' => '30.5%', 'top' => '71%'),
        '광주광역시' => array('left' => '24.5%', 'top' => '66.5%'),
        '경상남도' => array('left' => '54.5%', 'top' => '64.5%'),
        '울산광역시' => array('left' => '78.5%', 'top' => '56.5%'),
        '부산광역시' => array('left' => '68.5%', 'top' => '69%'),
        '제주특별자치도' => array('left' => '23.5%', 'top' => '92.5%')
    );

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getPageData() {
        $rows = $this->loadStatusRows();
        $tableRows = array();
        $regionStats = array();
        $totals = array(
            'libraryCount' => 0,
            'bookCount' => 0,
            'seatCount' => 0
        );

        foreach ($rows as $row) {
            $normalizedRow = $this->normalizeRow($row);
            $regionName = $normalizedRow['시도명'];

            $tableRows[] = $normalizedRow;
            $totals['libraryCount']++;
            $totals['bookCount'] += $normalizedRow['자료수(도서)'];
            $totals['seatCount'] += $normalizedRow['열람좌석수'];

            if (!isset($regionStats[$regionName])) {
                $regionStats[$regionName] = array(
                    'region' => $regionName,
                    'libraryCount' => 0,
                    'bookCount' => 0,
                    'seatCount' => 0,
                    'svgId' => isset($this->regionSvgMap[$regionName]) ? $this->regionSvgMap[$regionName] : '',
                    'markerPosition' => isset($this->regionMarkerPositions[$regionName]) ? $this->regionMarkerPositions[$regionName] : array('left' => '50%', 'top' => '50%')
                );
            }

            $regionStats[$regionName]['libraryCount']++;
            $regionStats[$regionName]['bookCount'] += $normalizedRow['자료수(도서)'];
            $regionStats[$regionName]['seatCount'] += $normalizedRow['열람좌석수'];
        }

        usort($tableRows, function ($left, $right) {
            return strcmp($left['시도명'], $right['시도명']);
        });

        $regionStats = array_values($regionStats);
        usort($regionStats, function ($left, $right) {
            return strcmp($left['region'], $right['region']);
        });

        return array(
            'rows' => $tableRows,
            'regionStats' => $regionStats,
            'totals' => $totals
        );
    }

    private function loadStatusRows() {
        $jsonFiles = glob(dirname(__DIR__) . '/data/*.json');
        if ($jsonFiles === false) {
            return array();
        }

        foreach ($jsonFiles as $file) {
            $decoded = json_decode(file_get_contents($file), true);
            if (!is_array($decoded) || !isset($decoded[0]) || !is_array($decoded[0])) {
                continue;
            }

            if (isset($decoded[0]['시도명']) && isset($decoded[0]['도서관명'])) {
                return $decoded;
            }
        }

        return array();
    }

    private function normalizeRow($row) {
        $regionName = isset($row['시도명']) ? trim($row['시도명']) : '';
        if ($regionName === '강원도') {
            $regionName = '강원특별자치도';
        }
        if ($regionName === '전라북도') {
            $regionName = '전북특별자치도';
        }

        return array(
            '도서관명' => isset($row['도서관명']) ? (string)$row['도서관명'] : '',
            '시도명' => $regionName,
            '시군구명' => isset($row['시군구명']) ? (string)$row['시군구명'] : '',
            '도서관유형' => isset($row['도서관유형']) ? (string)$row['도서관유형'] : '',
            '휴관일' => isset($row['휴관일']) ? (string)$row['휴관일'] : '',
            '평일운영시작시간' => isset($row['평일운영시작시각']) ? (string)$row['평일운영시작시각'] : '',
            '평일운영종료시간' => isset($row['평일운영종료시각']) ? (string)$row['평일운영종료시각'] : '',
            '열람좌석수' => isset($row['열람좌석수']) ? (int)$row['열람좌석수'] : 0,
            '자료수(도서)' => isset($row['자료수(도서)']) ? (int)$row['자료수(도서)'] : 0,
            '대출가능권수' => isset($row['대출가능권수']) ? (int)$row['대출가능권수'] : 0,
            '대출가능일수' => isset($row['대출가능일수']) ? (int)$row['대출가능일수'] : 0,
            '소재지도로주소명' => isset($row['소재지도로명주소']) ? (string)$row['소재지도로명주소'] : ''
        );
    }
}
