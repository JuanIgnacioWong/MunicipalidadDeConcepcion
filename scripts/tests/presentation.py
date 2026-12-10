"""Compare meaningful public HTML; WordPress's generated assets are checked separately."""
from html.parser import HTMLParser
class Presentation(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True);self.events=[];self.skip=0;self.verbatim=0
    def handle_starttag(self,tag,attrs):
        if tag in ['head','script','style']:
            self.skip+=1;return
        if self.skip:return
        if tag in ['pre','textarea']:self.verbatim+=1
        self.events.append(('start',tag,tuple(sorted(attrs))))
    def handle_startendtag(self,tag,attrs):
        if not self.skip:self.events.append(('single',tag,tuple(sorted(attrs))))
    def handle_endtag(self,tag):
        if tag in ['head','script','style']:
            self.skip=max(0,self.skip-1);return
        if self.skip:return
        self.events.append(('end',tag))
        if tag in ['pre','textarea']:self.verbatim=max(0,self.verbatim-1)
    def handle_data(self,data):
        if self.skip:return
        text=data if self.verbatim else ' '.join(data.split())
        if text:self.events.append(('text',text))
def normalized(html):
    parser=Presentation();parser.feed(html);return parser.events
