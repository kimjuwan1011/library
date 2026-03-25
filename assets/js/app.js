document.addEventListener('DOMContentLoaded', function () {
  fadeAlerts();
  initAuthLayer();
  initPopupModals();
  initSeatSelection();
  initLibraryStatusPage();
});

function fadeAlerts() {
  var alerts = document.querySelectorAll('.alert');
  setTimeout(function () {
    for (var i = 0; i < alerts.length; i++) {
      alerts[i].style.opacity = '0.2';
    }
  }, 2500);
}

function initAuthLayer() {
  var layer = document.getElementById('auth-layer');
  if (!layer) {
    return;
  }

  var triggers = document.querySelectorAll('[data-auth-trigger]');
  var tabs = document.querySelectorAll('[data-auth-target]');
  var closes = document.querySelectorAll('[data-auth-close]');
  var activeModal = document.body.getAttribute('data-auth-modal');

  for (var i = 0; i < triggers.length; i++) {
    triggers[i].addEventListener('click', function (event) {
      event.preventDefault();
      openAuthModal(this.getAttribute('data-auth-trigger'));
      if (history.replaceState) {
        history.replaceState(null, '', this.getAttribute('href'));
      }
    });
  }

  for (var j = 0; j < tabs.length; j++) {
    tabs[j].addEventListener('click', function () {
      openAuthModal(this.getAttribute('data-auth-target'));
    });
  }

  for (var k = 0; k < closes.length; k++) {
    closes[k].addEventListener('click', closeAuthModal);
  }

  if (activeModal) {
    openAuthModal(activeModal);
  }

  function openAuthModal(type) {
    layer.hidden = false;
    switchAuthTab(type === 'signup' ? 'signup' : 'login');
  }

  function closeAuthModal() {
    layer.hidden = true;
    if (history.replaceState) {
      history.replaceState(null, '', window.location.pathname);
    }
  }

  function switchAuthTab(type) {
    for (var i = 0; i < tabs.length; i++) {
      tabs[i].classList.toggle('is-active', tabs[i].getAttribute('data-auth-target') === type);
    }

    var forms = document.querySelectorAll('[data-auth-form]');
    for (var j = 0; j < forms.length; j++) {
      forms[j].classList.toggle('is-active', forms[j].getAttribute('data-auth-form') === type);
    }
  }
}

function initPopupModals() {
  var wrap = document.getElementById('popup-modal-wrap');
  var modals = document.querySelectorAll('[data-popup-modal]');
  if (!modals.length) {
    return;
  }

  var closes = document.querySelectorAll('[data-popup-close]');
  for (var i = 0; i < closes.length; i++) {
    closes[i].addEventListener('click', function () {
      var modal = this.closest('[data-popup-modal]');
      if (modal) {
        modal.style.display = 'none';
        hideWrapIfEmpty();
      }
    });
  }

  function hideWrapIfEmpty() {
    if (!wrap) {
      return;
    }
    var visible = wrap.querySelector('[data-popup-modal][style="display: none;"]');
    var allHidden = true;
    for (var i = 0; i < modals.length; i++) {
      if (modals[i].style.display !== 'none') {
        allHidden = false;
        break;
      }
    }
    if (allHidden) {
      wrap.style.display = 'none';
    }
  }
}

function initSeatSelection() {
  var grid = document.getElementById('seat-grid');
  var form = document.getElementById('seat-reservation-form');
  if (!grid || !form) {
    return;
  }

  var tooltip = document.getElementById('ui-tooltip');
  var countNode = document.getElementById('selected-seat-count');
  var countSummary = document.getElementById('seat-count-summary');
  var maxSelect = Number(grid.getAttribute('data-max-select') || 4);
  var isDragging = false;
  var limitNoticeLocked = false;

  syncSelectedCount();

  grid.addEventListener('mousedown', function (event) {
    var box = event.target.closest('[data-seat-box]');
    if (!box || box.classList.contains('reserved')) {
      return;
    }
    isDragging = true;
    toggleSeat(box);
    event.preventDefault();
  });

  grid.addEventListener('click', function (event) {
    var box = event.target.closest('[data-seat-box]');
    if (!box) {
      return;
    }

    // Prevent the label element from toggling the hidden checkbox a second time.
    event.preventDefault();
  });

  grid.addEventListener('mouseover', function (event) {
    var box = event.target.closest('[data-seat-box]');
    if (!box) {
      return;
    }

    var tooltipText = box.getAttribute('data-tooltip');
    if (tooltipText) {
      showTooltip(event, tooltipText);
    }

    if (!isDragging || box.classList.contains('reserved')) {
      return;
    }
    setSeat(box, true);
  });

  grid.addEventListener('mousemove', function (event) {
    moveTooltip(event);
  });

  grid.addEventListener('mouseleave', function () {
    hideTooltip();
  });

  document.addEventListener('mouseup', function () {
    isDragging = false;
    limitNoticeLocked = false;
  });

  form.addEventListener('submit', function (event) {
    if (getSelectedCount() < 1) {
      event.preventDefault();
      alert('예약할 좌석을 선택해주세요.');
    }
  });

  function toggleSeat(box) {
    var input = box.querySelector('input');
    setSeat(box, !input.checked);
  }

  function setSeat(box, shouldSelect) {
    var input = box.querySelector('input');
    if (!input || input.disabled) {
      return;
    }

    if (shouldSelect && getSelectedCount() >= maxSelect && !input.checked) {
      notifySelectionLimit();
      return;
    }

    input.checked = shouldSelect;
    box.classList.toggle('selected', shouldSelect);
    if (!shouldSelect) {
      limitNoticeLocked = false;
    }
    syncSelectedCount();
  }

  function getSelectedCount() {
    return grid.querySelectorAll('input:checked').length;
  }

  function syncSelectedCount() {
    var selectedCount = getSelectedCount();
    if (countNode) {
      countNode.textContent = String(selectedCount);
    }
    if (countSummary) {
      countSummary.classList.toggle('is-limit', selectedCount >= maxSelect);
    }
  }

  function notifySelectionLimit() {
    if (limitNoticeLocked) {
      return;
    }
    limitNoticeLocked = true;
    alert('좌석은 최대 4개까지만 선택할 수 있습니다.');
  }
}

function initLibraryStatusPage() {
  var page = document.querySelector('.library-status-page');
  var dataNode = document.getElementById('library-status-data');

  if (!page || !dataNode) {
    return;
  }

  var payload = JSON.parse(dataNode.textContent);
  var rows = payload.rows || [];
  var regionStats = payload.regionStats || [];
  var tooltip = document.getElementById('library-tooltip') || document.getElementById('ui-tooltip');
  var spotlight = document.getElementById('region-spotlight');
  var searchInput = document.getElementById('library-search-input');
  var sortSelect = document.getElementById('library-sort-select');
  var tableBody = document.getElementById('library-table-body');
  var tableSummary = document.getElementById('table-summary');
  var mapRoot = document.getElementById('library-map');
  var mapBarOverlays = document.getElementById('map-bar-overlays');
  var regionIndex = {};
  var mapRegionIndex = {};
  var activeRegion = '';

  for (var i = 0; i < regionStats.length; i++) {
    regionIndex[regionStats[i].region] = regionStats[i];
    mapRegionIndex[regionStats[i].region] = regionStats[i];
    if (regionStats[i].svgId) {
      mapRegionIndex[regionStats[i].svgId] = regionStats[i];
    }
  }

  enhanceMap(mapRoot, mapRegionIndex);
  renderMapBarOverlays(mapBarOverlays, regionStats, setActiveRegion, clearActiveRegion);
  renderMetricBars('library-count-bars', regionStats, 'libraryCount', '개', setActiveRegion, clearActiveRegion);
  renderMetricBars('book-count-bars', regionStats, 'bookCount', '권', setActiveRegion, clearActiveRegion);
  renderMetricBars('seat-count-bars', regionStats, 'seatCount', '석', setActiveRegion, clearActiveRegion);
  renderTable();

  searchInput.addEventListener('input', renderTable);
  sortSelect.addEventListener('change', renderTable);

  function renderTable() {
    var keyword = (searchInput.value || '').trim().toLowerCase();
    var sortValue = sortSelect.value;
    var filteredRows = rows.filter(function (row) {
      return row['도서관명'].toLowerCase().indexOf(keyword) !== -1;
    });

    filteredRows.sort(function (left, right) {
      if (sortValue === 'books-desc') {
        return right['자료수(도서)'] - left['자료수(도서)'];
      }
      if (sortValue === 'books-asc') {
        return left['자료수(도서)'] - right['자료수(도서)'];
      }
      var regionCompare = left['시도명'].localeCompare(right['시도명']);
      if (regionCompare !== 0) {
        return regionCompare;
      }
      return left['도서관명'].localeCompare(right['도서관명']);
    });

    var html = '';
    for (var i = 0; i < filteredRows.length; i++) {
      var row = filteredRows[i];
      html += '<tr>' +
        '<td>' + escapeHtml(row['시도명']) + '</td>' +
        '<td>' + highlightMatch(row['도서관명'], keyword) + '</td>' +
        '<td>' + escapeHtml(row['시군구명']) + '</td>' +
        '<td>' + escapeHtml(row['도서관유형']) + '</td>' +
        '<td>' + escapeHtml(row['휴관일']) + '</td>' +
        '<td>' + escapeHtml(row['평일운영시작시간']) + '</td>' +
        '<td>' + escapeHtml(row['평일운영종료시간']) + '</td>' +
        '<td>' + formatNumber(row['열람좌석수']) + '</td>' +
        '<td>' + formatNumber(row['자료수(도서)']) + '</td>' +
        '<td>' + formatNumber(row['대출가능권수']) + '</td>' +
        '<td>' + formatNumber(row['대출가능일수']) + '</td>' +
        '<td>' + escapeHtml(row['소재지도로주소명']) + '</td>' +
      '</tr>';
    }

    if (!html) {
      html = '<tr><td colspan="12" class="empty-state">검색 결과가 없습니다.</td></tr>';
    }

    tableBody.innerHTML = html;
    tableSummary.textContent = '검색 결과 ' + formatNumber(filteredRows.length) + '개 / 전체 ' + formatNumber(rows.length) + '개 도서관';
  }

  function enhanceMap(root, regionMap) {
    if (!root) {
      return;
    }

    var regions = root.querySelectorAll('path.land');
    for (var i = 0; i < regions.length; i++) {
      (function (path) {
        var title = path.getAttribute('title') || '';
        var regionKey = path.getAttribute('id') || title;
        var regionStat = regionMap[regionKey] || regionMap[title] || null;
        path.setAttribute('data-region', regionStat ? regionStat.region : title);
        path.classList.add('map-region');

        path.addEventListener('mouseenter', function (event) {
          if (!regionStat) {
            return;
          }
          setActiveRegion(regionStat.region);
          showTooltip(event, regionStat.region + '\n도서관 ' + formatNumber(regionStat.libraryCount) + '개\n자료 ' + formatNumber(regionStat.bookCount) + '권\n좌석 ' + formatNumber(regionStat.seatCount) + '석');
        });

        path.addEventListener('mousemove', moveTooltip);
        path.addEventListener('mouseleave', function () {
          clearActiveRegion();
          hideTooltip();
        });
      })(regions[i]);
    }
  }

  function renderMetricBars(containerId, stats, key, unit, onEnter, onLeave) {
    var container = document.getElementById(containerId);
    if (!container) {
      return;
    }

    var maxValue = 0;
    for (var i = 0; i < stats.length; i++) {
      maxValue = Math.max(maxValue, stats[i][key]);
    }

    var html = '';
    for (var j = 0; j < stats.length; j++) {
      var stat = stats[j];
      var height = maxValue === 0 ? 0 : Math.max(10, Math.round((stat[key] / maxValue) * 100));
      html += '<button type="button" class="region-bar" data-region="' + escapeHtml(stat.region) + '" data-value="' + stat[key] + '" data-unit="' + unit + '">' +
        '<span class="bar-track"><span class="bar-fill" style="height:' + height + '%"></span></span>' +
        '<span class="bar-label">' + escapeHtml(getShortRegionName(stat.region)) + '</span>' +
      '</button>';
    }
    container.innerHTML = html;

    var bars = container.querySelectorAll('.region-bar');
    for (var k = 0; k < bars.length; k++) {
      bars[k].addEventListener('mouseenter', function (event) {
        var regionName = this.getAttribute('data-region');
        var value = Number(this.getAttribute('data-value'));
        onEnter(regionName);
        showTooltip(event, regionName + '\n' + metricLabel(key) + ' ' + formatNumber(value) + this.getAttribute('data-unit'));
      });
      bars[k].addEventListener('mousemove', moveTooltip);
      bars[k].addEventListener('mouseleave', function () {
        onLeave();
        hideTooltip();
      });
    }
  }

  function renderMapBarOverlays(container, stats, onEnter, onLeave) {
    if (!container) {
      return;
    }

    var maxLibrary = 0;
    var maxBook = 0;
    var maxSeat = 0;
    for (var i = 0; i < stats.length; i++) {
      maxLibrary = Math.max(maxLibrary, stats[i].libraryCount);
      maxBook = Math.max(maxBook, stats[i].bookCount);
      maxSeat = Math.max(maxSeat, stats[i].seatCount);
    }

    var html = '';
    for (var j = 0; j < stats.length; j++) {
      var stat = stats[j];
      html += '<button type="button" class="map-bar-group" data-region="' + escapeHtml(stat.region) + '" style="left:' + escapeHtml(stat.markerPosition.left) + ';top:' + escapeHtml(stat.markerPosition.top) + ';">' +
        '<span class="map-bar-stack">' +
          '<span class="map-bar map-bar-library" style="height:' + relativeMarkerHeight(stat.libraryCount, maxLibrary) + 'px"></span>' +
          '<span class="map-bar map-bar-book" style="height:' + relativeMarkerHeight(stat.bookCount, maxBook) + 'px"></span>' +
          '<span class="map-bar map-bar-seat" style="height:' + relativeMarkerHeight(stat.seatCount, maxSeat) + 'px"></span>' +
        '</span>' +
        '<span class="map-bar-region">' + escapeHtml(getShortRegionName(stat.region)) + '</span>' +
      '</button>';
    }
    container.innerHTML = html;

    var groups = container.querySelectorAll('.map-bar-group');
    for (var k = 0; k < groups.length; k++) {
      groups[k].addEventListener('mouseenter', function (event) {
        var stat = regionIndex[this.getAttribute('data-region')];
        onEnter(stat.region);
        showTooltip(event, stat.region + '\n도서관 ' + formatNumber(stat.libraryCount) + '개\n자료 ' + formatNumber(stat.bookCount) + '권\n좌석 ' + formatNumber(stat.seatCount) + '석');
      });
      groups[k].addEventListener('mousemove', moveTooltip);
      groups[k].addEventListener('mouseleave', function () {
        onLeave();
        hideTooltip();
      });
    }
  }

  function setActiveRegion(regionName) {
    activeRegion = regionName;
    syncActiveRegion();
    updateSpotlight(regionName);
  }

  function clearActiveRegion() {
    activeRegion = '';
    syncActiveRegion();
    updateSpotlight('');
  }

  function syncActiveRegion() {
    var currentMapRegions = document.querySelectorAll('[data-region]');
    for (var i = 0; i < currentMapRegions.length; i++) {
      currentMapRegions[i].classList.toggle('is-active', currentMapRegions[i].getAttribute('data-region') === activeRegion);
    }
  }

  function updateSpotlight(regionName) {
    if (!spotlight) {
      return;
    }
    if (!regionName || !regionIndex[regionName]) {
      spotlight.innerHTML = '<strong>전체 지역</strong><span>17개 시도 기준 집계</span>';
      return;
    }
    var stat = regionIndex[regionName];
    spotlight.innerHTML = '<strong>' + escapeHtml(regionName) + '</strong><span>도서관 ' + formatNumber(stat.libraryCount) + '개 / 자료 ' + formatNumber(stat.bookCount) + '권 / 좌석 ' + formatNumber(stat.seatCount) + '석</span>';
  }
}

function showTooltip(event, text) {
  var tooltip = document.getElementById('ui-tooltip') || document.getElementById('library-tooltip');
  if (!tooltip || !text) {
    return;
  }
  tooltip.textContent = text;
  tooltip.hidden = false;
  moveTooltip(event);
}

function moveTooltip(event) {
  var tooltip = document.getElementById('ui-tooltip') || document.getElementById('library-tooltip');
  if (!tooltip || tooltip.hidden) {
    return;
  }
  tooltip.style.left = event.clientX + 18 + 'px';
  tooltip.style.top = event.clientY + 18 + 'px';
}

function hideTooltip() {
  var tooltip = document.getElementById('ui-tooltip') || document.getElementById('library-tooltip');
  if (tooltip) {
    tooltip.hidden = true;
  }
}

function metricLabel(key) {
  if (key === 'libraryCount') {
    return '도서관';
  }
  if (key === 'bookCount') {
    return '자료';
  }
  return '열람 좌석';
}

function getShortRegionName(region) {
  return region
    .replace('특별자치도', '')
    .replace('특별자치시', '세종')
    .replace('특별시', '')
    .replace('광역시', '')
    .replace('도', '');
}

function highlightMatch(text, keyword) {
  if (!keyword) {
    return escapeHtml(text);
  }

  var lowerText = text.toLowerCase();
  if (lowerText.indexOf(keyword) === -1) {
    return escapeHtml(text);
  }

  var start = 0;
  var html = '';
  var index = lowerText.indexOf(keyword, start);

  while (index !== -1) {
    html += escapeHtml(text.slice(start, index));
    html += '<mark>' + escapeHtml(text.slice(index, index + keyword.length)) + '</mark>';
    start = index + keyword.length;
    index = lowerText.indexOf(keyword, start);
  }

  html += escapeHtml(text.slice(start));
  return html;
}

function formatNumber(value) {
  return Number(value || 0).toLocaleString('ko-KR');
}

function relativeMarkerHeight(value, maxValue) {
  if (!maxValue) {
    return 10;
  }
  return Math.max(10, Math.round((value / maxValue) * 48));
}

function escapeHtml(value) {
  return String(value == null ? '' : value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}
