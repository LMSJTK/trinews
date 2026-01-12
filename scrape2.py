import sys
import requests
from bs4 import BeautifulSoup
from bs4.element import Comment


def tag_visible(element):
    if element.parent.name in ['style', 'script', 'head', 'title', 'meta', '[document]']:
        return False
    if isinstance(element, Comment):
        return False
    return True


def scrape_html(url):
    # Send a GET request to the provided URL with redirect handling
    response = requests.get(url, allow_redirects=True)

    # Check if the request was successful
    if response.status_code == 200:
        # Create a BeautifulSoup object with the response text
        soup = BeautifulSoup(response.text, 'html.parser')

        # REMOVE UNWANTED TAGS
        for script_or_style in soup(['script', 'style', 'header', 'footer', 'nav', 'aside']):
            script_or_style.decompose()
        
        # Specify the container where the content lies (you need to inspect the HTML of the website)
        main_content = soup.find(attrs={"class": "article-content"})  # Update to the appropriate class or id
        
        # If specific container not found, iterate over common tags
        if not main_content:
            main_content = soup
            
        text_content = ""
        
        texts = main_content.find_all(text=True)
        visible_texts = filter(tag_visible, texts)
        
        # Iterate over visible text elements and concatenate
        for text_element in visible_texts:
            text = text_element.strip()
            if text and len(text) > 1:  # Improved condition to exclude non-article text
                text_content += text + "\n"
        print(text_content)
    else:
        print(f"Failed to get HTML from the URL: {url}")

if __name__ == '__main__':
    # Get URLs from command line arguments
    urls = sys.argv[1:]

    # Validate if URLs are provided
    if not urls:
        print("Please provide at least one URL as an argument.")
        sys.exit(1)

    for url in urls:
        scrape_html(url)
