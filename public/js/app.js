// The page only talks to OUR backend (api/...). The backend talks to the public API.
function holidayRow(h) {
  const name = $('<td>').append($('<div>').text(h.localName));
  if (h.localName !== h.name) {
    name.append($('<div class="text-muted small">').text(h.name));
  }
  if (!h.nationwide) {
    name.append($('<span class="badge text-bg-secondary">').text('Some regions only'));
  }
  return $('<tr>').append(
    $('<td class="text-nowrap">').text(h.date),
    $('<td>').text(h.weekday).toggleClass('text-danger', h.weekend),
    name
  );
}

function showHolidays() {
  $('#result').text('Loading…');
  $.ajax({ url: 'api/holidays.php', data: { country: $('#country').val(), year: $('#year').val() }, dataType: 'json' })
    .done(function (r) {
      const result = $('#result').empty().append(
        $('<h2 class="h4">').text(r.country + ' ' + r.year),
        $('<p>').text(r.count + ' holidays, ' + r.onWeekend + ' on a weekend')
      );
      if (r.next) {
        const when = r.next.daysLeft === 0 ? 'today' : 'in ' + r.next.daysLeft + ' day(s)';
        result.append($('<p class="alert alert-success">').text('Next: ' + r.next.name + ', ' + when));
      }
      result.append($('<table class="table mb-0">').append($('<tbody>').append(r.holidays.map(holidayRow))));
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#year').val(new Date().getFullYear());
  $('#search').on('submit', function (e) { e.preventDefault(); showHolidays(); });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});
