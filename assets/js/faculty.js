// Load data from database via PHP
async function loadFacultyData() {
  try {
    // Instead of fetching JSON, get data from PHP
    const response = await fetch('get_faculty_data.php'); // आपको यह PHP file बनानी होगी
    if (response.ok) {
      const facultyData = await response.json();
      return facultyData;
    } else {
      throw new Error('Failed to fetch faculty data');
    }
  } catch (error) {
    console.warn('Could not load faculty data, using embedded data.', error);
    // Use embedded data as fallback
    return EMBEDDED_FACULTY;
  }
}