/* js/expenses.js: jQuery + Ajax for the Expenses page.
 *  1. Live search: the table reloads while you type, with no page refresh.
 *  2. Ajax delete: the row is removed and the totals refresh without a reload.
 * The server still checks everything (login, CSRF token, ownership). */

$(function () {
  var $form    = $('#filterForm');
  var $results = $('#expense-results');
  var $message = $('#ajax-message');
  var timer    = null;   // used to wait until the user stops typing
  var request  = null;   // the Ajax request in progress

  /* Show a short message above the table, then fade it after 4 seconds */
  function showMessage(text, type) {
    $message.empty().append(
      $('<div>', { 'class': 'alert alert-' + (type || 'success'), text: text })
    );
    setTimeout(function () { $message.empty(); }, 4000);
  }

  /* Ask the server for the table that matches the current filters */
  function loadResults() {
    if (request) { request.abort(); }          // ignore older searches still running
    $results.addClass('is-loading');

    request = $.get('expenses-search.php', $form.serialize())
      .done(function (html) {
        $results.html(html);                   // the server already escaped the text
        // Keep the filters in the address bar so a refresh shows the same results
        history.replaceState(null, '', 'expenses.php?' + $form.serialize());
      })
      .fail(function (xhr, status) {
        if (status === 'abort') { return; }
        showMessage('Could not load expenses. Please try again.', 'error');
      })
      .always(function () { $results.removeClass('is-loading'); });
  }

  /* Live search: wait 300 ms after the last key press, then reload */
  $('#q').on('input', function () {
    clearTimeout(timer);
    timer = setTimeout(loadResults, 300);
  });

  /* Changing the category reloads straight away */
  $('#category').on('change', loadResults);

  /* The Filter button still works, but uses Ajax too */
  $form.on('submit', function (event) {
    event.preventDefault();
    loadResults();
  });

  /* Reset clears the fields and reloads the full list */
  $('#resetFilter').on('click', function (event) {
    event.preventDefault();
    $('#q').val('');
    $('#category').val('0');
    loadResults();
  });

  /* Ajax delete. The handler is attached to the container because the table
   * is replaced on every search, so the buttons inside it are new each time. */
  $results.on('submit', '.delete-form', function (event) {
    // The form's own confirm() ran first. If the user pressed Cancel, stop here.
    if (event.isDefaultPrevented()) { return; }
    event.preventDefault();

    var $deleteForm = $(this);

    $.post($deleteForm.attr('action'), $deleteForm.serialize(), null, 'json')
      .done(function (response) {
        if (response.ok) {
          $deleteForm.closest('tr').fadeOut(300, function () {
            loadResults();                     // refresh the rows and the total
            showMessage(response.message, 'success');
          });
        } else {
          showMessage(response.message, 'error');
        }
      })
      .fail(function () {
        showMessage('Could not delete the expense. Please try again.', 'error');
      });
  });
});