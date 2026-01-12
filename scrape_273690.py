import sys
import requests
from bs4 import BeautifulSoup


def scrape_html(url):
    # Send a GET request to the provided URL with redirect handling
    response = requests.get(url, allow_redirects=True)

    # Check if the request was successful
    if response.status_code == 200:
        # Create a BeautifulSoup object with the response text
        soup = BeautifulSoup(response.text, 'html.parser')
        # Find the HTML element(s) containing the desired text
        # and extract the text content
        text_content = ""
        for element in soup.find_all(['p', 'span', 'div']):
            # Check if element has any children (e.g., nested divs)
            if len(list(element.descendants)) == 1:
                text_content += element.text.strip() + "\n"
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
