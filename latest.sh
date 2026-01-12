#!/bin/bash
curl -sA Mozilla 'https://news.google.com/rss/search?q=kingsport%20AND%20tn%20when%3A1d&hl=en-US&gl=US&ceid=US%3Aen' >> kingsport.xml
curl -sA Mozilla 'https://news.google.com/rss/search?q=johnson%20AND%20city%20AND%20tn%20when%3A1d&hl=en-US&gl=US&ceid=US%3Aen' >> johnsoncity.xml
curl -sA Mozilla 'https://news.google.com/rss/search?q=bristol%20AND%20tn%20when%3A1d&hl=en-US&gl=US&ceid=US%3Aen' >> bristol.xml
exit 0
