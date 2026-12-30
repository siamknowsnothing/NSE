document.addEventListener('DOMContentLoaded', function () {
  var addBtn = document.getElementById('add-faq-row');
  var rows = document.getElementById('faq-rows');
  if (addBtn && rows) {
    addBtn.addEventListener('click', function () {
      var n = rows.querySelectorAll('.admin-faq-row').length;
      var row = document.createElement('div');
      row.className = 'admin-faq-row';
      row.innerHTML =
        '<label class="sr-only" for="faq-q-added-' + n + '">FAQ question</label>' +
        '<input id="faq-q-added-' + n + '" type="text" name="faq_question[]" placeholder="Question">' +
        '<label class="sr-only" for="faq-a-added-' + n + '">FAQ answer</label>' +
        '<textarea id="faq-a-added-' + n + '" name="faq_answer[]" placeholder="Answer" rows="2"></textarea>';
      rows.appendChild(row);
    });
  }
});
