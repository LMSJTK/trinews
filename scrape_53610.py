import sys
import re
import requests
from bs4 import BeautifulSoup

def scrape_html(url):
    # Send a GET request to the provided URL with redirect handling
    response = requests.get(url, allow_redirects=True)

    # Check if the request was successful
    if response.status_code == 200:
        # Try to get the correct encoding
        encoding = response.apparent_encoding or response.encoding or 'utf-8'
        # Create a BeautifulSoup object with the response text and correct encoding
        soup = BeautifulSoup(response.content, 'html.parser', from_encoding=encoding)
        text_content = ""
        
        # Assume that the actual content is within article tag (update the tag as needed)
        content = soup.find('article')
        if content is None:
            # In case there is no article tag found, revert to the original behavior
            content = soup
        
        for element in content.find_all(['p', 'span', 'div']):
            # Check if element has any children (e.g., nested divs)
            if len(list(element.descendants)) == 1:
                text_content += element.text.strip() + "\n"
        return text_content
    else:
        return 'failed'

def clean_text(text):
    # Define the pattern of unwanted characters
    pattern = r'kAm[\s\S]*?m(?!\w)'
    # Substitute the unwanted patterns with an empty string
    cleaned_text = re.sub(pattern, '', text, flags=re.M)
    return cleaned_text

if __name__ == '__main__':
    # Get URLs from command line arguments
    urls = sys.argv[1:]

    # Validate if URLs are provided
    if not urls:
        print("Please provide at least one URL as an argument.")
        sys.exit(1)

    for url in urls:
        text_contents = scrape_html(url)
        cleaned_text = clean_text(text_contents)
        print(cleaned_text)
