// Wait for DOM to load
document.addEventListener('DOMContentLoaded', () => {
  const gridContainer = document.getElementById('departmentGrid');

  // Fetch JSON data
  fetch('data.json')
    .then(response => {
      if (!response.ok) {
        throw new Error('JSON file not found or network error');
      }
      return response.json();
    })
    .then(data => {
      renderCards(data.departments);
    })
    .catch(error => {
      console.error('Error loading data:', error);
      // Fallback: show error message in grid
      gridContainer.innerHTML = `<p style="grid-column:1/-1; text-align:center; color:#a00;">❌ Data load failed. Please make sure <strong>data.json</strong> is present and you are running on a local server (e.g., Live Server).</p>`;
    });
});

/**
 * Render department cards into the grid
 * @param {Array} departments - array of department objects
 */
function renderCards(departments) {
  const gridContainer = document.getElementById('departmentGrid');
  let html = '';

  departments.forEach(dept => {
    // Build table rows from toppers
    let tableRows = '';
    dept.toppers.forEach(topper => {
      tableRows += `
        <tr>
          <td>${topper.rank}</td>
          <td>${topper.name}</td>
          <td>${topper.percentage}</td>
        </tr>
      `;
    });

    // Create card HTML
    html += `
      <div class="card">
        <h3 class="branch-title">${dept.icon || '📚'} ${dept.name}</h3>
        <div class="table-responsive">
          <table class="topper-table">
            <thead>
              <tr>
                <th>Sr.No</th>
                <th>Name</th>
                <th>Percentage</th>
              </tr>
            </thead>
            <tbody>
              ${tableRows}
            </tbody>
          </table>
        </div>
      </div>
    `;
  });

  gridContainer.innerHTML = html;
}