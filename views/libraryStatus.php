<?php
function libraryStatusSanitizeUtf8($value) {
    if (is_array($value)) {
        $sanitized = array();
        foreach ($value as $key => $item) {
            $sanitized[$key] = libraryStatusSanitizeUtf8($item);
        }
        return $sanitized;
    }

    if (!is_string($value)) {
        return $value;
    }

    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'UTF-8//IGNORE', $value);
        if ($converted !== false) {
            return $converted;
        }
    }

    return $value;
}

$pagePayload = array(
    'rows' => $rows,
    'regionStats' => $regionStats,
    'totals' => $totals
);

$pagePayloadJson = json_encode(
    libraryStatusSanitizeUtf8($pagePayload),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
?>
<section class="card library-status-page">
    <div class="library-status-hero">
        <div>
            <p class="eyebrow">Library Status</p>
            <h2>전국 도서관 현황</h2>
            <p class="muted">대한민국 지도를 기준으로 지역별 도서관 수, 자료 수, 열람 좌석 수를 한 번에 확인할 수 있습니다.</p>
        </div>
        <div class="library-status-totals">
            <div class="library-total-card">
                <span>전체 도서관 수</span>
                <strong id="total-library-count"><?php echo number_format($totals['libraryCount']); ?></strong>
            </div>
            <div class="library-total-card">
                <span>전체 자료 수</span>
                <strong id="total-book-count"><?php echo number_format($totals['bookCount']); ?></strong>
            </div>
            <div class="library-total-card">
                <span>전체 열람 좌석 수</span>
                <strong id="total-seat-count"><?php echo number_format($totals['seatCount']); ?></strong>
            </div>
        </div>
    </div>

    <div class="library-status-layout">
        <section class="library-map-panel">
            <div class="panel-header">
                <div>
                    <h3>전국 지도</h3>
                    <p class="muted">지역에 마우스를 올리면 지도와 그래프가 함께 강조됩니다.</p>
                </div>
                <div class="region-spotlight" id="region-spotlight">
                    <strong>전체 지역</strong>
                    <span>17개 시도 기준 집계</span>
                </div>
            </div>
            <div class="library-map-shell">
                <div class="library-map-stage" id="library-map-stage">
                    <div class="library-map" id="library-map">
                        <?php echo $svgMapMarkup; ?>
                    </div>
                    <div class="map-bar-overlays" id="map-bar-overlays"></div>
                </div>
            </div>
        </section>

        <section class="library-chart-panel">
            <div class="panel-header">
                <div>
                    <h3>지역별 상대 그래프</h3>
                    <p class="muted">막대 높이는 같은 지표 안에서 지역별 상대 크기로 표현됩니다.</p>
                </div>
            </div>
            <div class="metric-grid">
                <section class="metric-card">
                    <div class="metric-card-header">
                        <h4>전체 도서관 수</h4>
                        <span>단위: 개</span>
                    </div>
                    <div class="region-bars" id="library-count-bars"></div>
                </section>
                <section class="metric-card">
                    <div class="metric-card-header">
                        <h4>전체 자료 수(도서)</h4>
                        <span>단위: 권</span>
                    </div>
                    <div class="region-bars" id="book-count-bars"></div>
                </section>
                <section class="metric-card">
                    <div class="metric-card-header">
                        <h4>전체 열람 좌석 수</h4>
                        <span>단위: 석</span>
                    </div>
                    <div class="region-bars" id="seat-count-bars"></div>
                </section>
            </div>
        </section>
    </div>

    <section class="library-table-section">
        <div class="panel-header table-toolbar">
            <div>
                <h3>도서관 목록</h3>
                <p class="muted">도서관명 실시간 검색과 자료 수 기준 오름차순/내림차순 정렬을 지원합니다.</p>
            </div>
            <div class="table-controls">
                <label class="search-field">
                    <span>도서관명 검색</span>
                    <input type="search" id="library-search-input" placeholder="도서관명을 입력하세요">
                </label>
                <label class="sort-field">
                    <span>자료 수 정렬</span>
                    <select id="library-sort-select">
                        <option value="region-asc">시도명 오름차순</option>
                        <option value="books-desc">자료수(도서) 내림차순</option>
                        <option value="books-asc">자료수(도서) 오름차순</option>
                    </select>
                </label>
            </div>
        </div>

        <div class="table-summary" id="table-summary">
            전체 <?php echo number_format(count($rows)); ?>개 도서관
        </div>

        <div class="library-table-wrap">
            <table class="library-table">
                <thead>
                    <tr>
                        <th>시도명</th>
                        <th>도서관명</th>
                        <th>시군구명</th>
                        <th>도서관유형</th>
                        <th>휴관일</th>
                        <th>평일운영시작시간</th>
                        <th>평일운영종료시간</th>
                        <th>열람좌석수</th>
                        <th>자료수(도서)</th>
                        <th>대출가능권수</th>
                        <th>대출가능일수</th>
                        <th>소재지도로주소명</th>
                    </tr>
                </thead>
                <tbody id="library-table-body"></tbody>
            </table>
        </div>
    </section>

    <div class="library-tooltip" id="library-tooltip" hidden></div>
    <script id="library-status-data" type="application/json"><?php echo $pagePayloadJson !== false ? $pagePayloadJson : '{"rows":[],"regionStats":[],"totals":{"libraryCount":0,"bookCount":0,"seatCount":0}}'; ?></script>
</section>
