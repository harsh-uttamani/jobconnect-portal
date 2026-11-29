from docx import Document
from docx.shared import Pt, Inches

def create_documentation():
    doc = Document()
    
    # 2. Project Title
    doc.add_heading('2. Project Title', level=1)
    doc.add_paragraph('JobConnect - Online Job & Internship Portal\n')
    
    # 3. Project overview / intro
    doc.add_heading('3. Project Overview / Introduction', level=1)
    intro_text = (
        "JobConnect is a web-based Job and Internship Portal designed for campus recruitment. "
        "It provides a seamless platform where students can browse and apply for job or internship postings, "
        "while recruiters can post new openings, manage job listings, and review applications efficiently.\n\n"
        "The project utilizes a modern technology stack including HTML5, CSS3 with Bootstrap 5 for a responsive, "
        "mobile-friendly UI, and AngularJS combined with jQuery for dynamic front-end interactions and single-page application behavior. "
        "On the backend, PHP is used to build REST-style APIs, handling session-based authentication and routing. "
        "The database architecture uses a polyglot persistence model: MySQL is used for structured, relational data such as user accounts and applications, "
        "while MongoDB is used for flexible, unstructured data like job postings which can vary widely in shape and requirements."
    )
    doc.add_paragraph(intro_text)
    
    # 4. Code and output
    doc.add_heading('4. Code', level=1)
    
    doc.add_paragraph('Below are the core source code files for the project. Note: Screenshots of the outputs/pages can be appended below this section as needed.\n')
    
    files_to_include = [
        ('Main HTML Page (public/index.html)', 'public/index.html', 150),
        ('Main Stylesheet (assets/css/style.css)', 'assets/css/style.css', 150),
        ('AngularJS Application Logic (assets/js/app.js)', 'assets/js/app.js', 150)
    ]
    
    for title, filepath, line_limit in files_to_include:
        doc.add_heading(title, level=2)
        try:
            with open(filepath, 'r', encoding='utf-8') as f:
                lines = f.readlines()
                content = "".join(lines[:line_limit])
                if len(lines) > line_limit:
                    content += "\n\n... [Code truncated for documentation brevity] ..."
                
            code_para = doc.add_paragraph(content)
            code_para.style.font.name = 'Courier New'
            code_para.style.font.size = Pt(8)
        except Exception as e:
            doc.add_paragraph(f"Could not load file: {e}")
            
    # Note for screenshots
    doc.add_heading('Output (Screenshots)', level=2)
    doc.add_paragraph('[Please insert your project screenshots here as per the documentation guidelines]')

    doc.save('JobConnect_Documentation.docx')
    print("Documentation saved successfully as JobConnect_Documentation.docx")

if __name__ == '__main__':
    create_documentation()
