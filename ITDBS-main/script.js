
document.addEventListener('DOMContentLoaded', () => {
    initDropdownMenus();
    initPortfolioTools();
});

// Dropdown 3-dots menu toggle
function initDropdownMenus() {
    document.querySelectorAll('.dots-button').forEach(button => {
        button.addEventListener('click', function (e) {
            e.stopPropagation();
            const menu = this.nextElementSibling;

            // Close all other dropdowns
            document.querySelectorAll('.dropdown-content').forEach(drop => {
                if (drop !== menu) drop.style.display = 'none';
            });

            // Toggle current menu
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-content').forEach(drop => {
            drop.style.display = 'none';
        });
    });
}

// Portfolio tools logic
function initPortfolioTools() {
    window.clearForm = function () {
        const titleField = document.querySelector('input[name="project_title"]');
        const descField = document.querySelector('textarea[name="project_description"]');
        if (titleField && descField) {
            titleField.value = '';
            descField.value = '';
        }
    };

    window.previewPortfolio = function () {
        const title = document.querySelector('input[name="project_title"]').value.trim();
        const description = document.querySelector('textarea[name="project_description"]').value.trim();

        if (!title || !description) {
            alert("⚠️ Please fill in both fields to preview your portfolio.");
            return;
        }

        const previewMessage = `
📄 Portfolio Preview:
---------------------------
📝 Title: ${title}

🖊️ Description:
${description}
        `;
        alert(previewMessage);
    };

    window.showTips = function () {
        const tips = `
💡 Portfolio Writing Tips:
-----------------------------------
✔ Use a clear, specific title (e.g., "Weather App using ReactJS")
✔ Summarize the purpose of your project
✔ Highlight your role and what you built
✔ Mention the technologies you used
✔ Keep it professional but show your personality
        `;
        alert(tips);
    };
}

