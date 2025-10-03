const category = document.getElementById('category');
category.addEventListener('change', getSubCategories);

async function getSubCategories() {
  const categoryId = category.value;
  const url = `${window.location.origin}/subcategories/${categoryId}`;

  const response = await fetch(url);

  if (!response.ok) {
    throw new Error(`Failed to fetch subcategories. Status: ${response.status}`)
  }

  const data = await response.json();

  const subCategoryElement = document.getElementById('sub_category');
  subCategoryElement.innerHTML = '';
  const currentLang = document.documentElement.lang || 'ar';
  data.data.forEach((ele) => {
    const option = document.createElement('option');
    option.value = ele.id;
    option.innerHTML = ele.name[currentLang] || ele.name.ar
    subCategoryElement.appendChild(option);
  });
}

getSubCategories();
