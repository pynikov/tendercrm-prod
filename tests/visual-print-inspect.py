"""Inspect/render synthetic native PDFs; values never enter stdout or summary."""
from pathlib import Path
import hashlib,json,re,subprocess,sys
import pdfplumber
from pypdf import PdfReader

folder=Path(sys.argv[1]).resolve()
results=[]
normalize=lambda value:re.sub(r'\s+','',value)
for section in ['customers','executors','responsible_persons','tenders']:
    pdf=folder/(section+'.pdf')
    expected=json.loads((folder/(section+'-expected.json')).read_text(encoding='utf-8'))
    if not expected['synthetic']:raise RuntimeError('Synthetic-only evidence required')
    reader=PdfReader(pdf)
    text=''.join(page.extract_text() or '' for page in reader.pages)
    missing=[index for index,value in enumerate(expected['values']) if normalize(value) not in normalize(text)]
    bounds=[]
    with pdfplumber.open(pdf) as doc:
        for number,page in enumerate(doc.pages,1):
            outside=[c for c in page.chars if c.get('text','').strip() and (c['x0'] < -1 or c['x1'] > page.width+1 or c['top'] < -1 or c['bottom'] > page.height+1)]
            bounds.append({'page':number,'width':float(page.width),'height':float(page.height),'characters':len(page.chars),'outsidePage':len(outside)})
    render=subprocess.run(['pdftoppm','-png','-r','120',str(pdf),str(folder/section)],capture_output=True,timeout=120)
    result={'section':section,'pages':len(reader.pages),'sha256':hashlib.sha256(pdf.read_bytes()).hexdigest(),'missingSyntheticValueIndexes':missing,'expectedValueCount':len(expected['values']),'bounds':bounds,'renderPassed':render.returncode==0,'landscape':all(float(page.mediabox.width)>float(page.mediabox.height) for page in reader.pages)}
    result['passed']=not missing and all(p['outsidePage']==0 and p['characters']>0 for p in bounds) and result['renderPassed'] and result['landscape']
    results.append(result)
report={'documents':len(results),'passed':sum(r['passed'] for r in results),'manualPngReviewRequired':True,'results':results}
(folder/'pdf-report.json').write_text(json.dumps(report,ensure_ascii=False,indent=2)+'\n',encoding='utf-8')
print(json.dumps(report,ensure_ascii=False))
sys.exit(0 if report['passed']==4 else 1)
