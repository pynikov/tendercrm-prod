<?php
/** Page-size and page parsing never cast arrays or accept obsolete large sizes. */
function paginationPerPage($value=null):int {
    return in_array($value,[10,'10'],true)?10:25;
}
function paginationPage($value=null):int {
    if(!is_int($value)&&!is_string($value))return 1;
    $page=filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    return $page===false?1:$page;
}
/** Preserve scalar filters and independent page keys, without propagating arrays. */
function paginationQuery(array $overrides=[]):array {
    $query=[];
    foreach(array_merge($_GET,$overrides) as $key=>$value){
        if(is_string($key)&&(is_string($value)||is_int($value)))$query[$key]=$value;
    }
    $query['per_page']=paginationPerPage($query['per_page']??null);
    return $query;
}
/** Accessible pagination. Empty lists show 0–0; links preserve active filters. */
function renderPagination($currentPage,$totalPages,$totalRecords,$perPage,$paginationKey='page',$anchor=''):void {
    static $instance=0;$instance++;
    $totalRecords=max(0,(int)$totalRecords);$perPage=paginationPerPage($perPage);
    $paginationKey=is_string($paginationKey)&&preg_match('/^[a-z][a-z0-9_]*$/D',$paginationKey)?$paginationKey:'page';
    $anchor=is_string($anchor)?ltrim($anchor,'#'):'';
    $totalPages=max(1,(int)ceil($totalRecords/$perPage));$currentPage=min(paginationPage($currentPage),$totalPages);
    $first=$totalRecords?($currentPage-1)*$perPage+1:0;$last=min($currentPage*$perPage,$totalRecords);
    $url=static fn(int $page):string=>htmlspecialchars('?'.http_build_query(paginationQuery([$paginationKey=>$page,'per_page'=>$perPage])).($anchor!==''?'#'.rawurlencode($anchor):''),ENT_QUOTES,'UTF-8');
    $changeHandler="const u=new window.URL(window.location.href);u.searchParams.set('per_page',this.value);for(const k of [...u.searchParams.keys()]){if(/^(?:page|users_page|backups_page|dict_page_[a-z0-9_]+)$/.test(k))u.searchParams.set(k,'1');}u.searchParams.set(".json_encode($paginationKey).",'1');".($anchor!==''?'u.hash='.json_encode($anchor).';':'')."window.location.assign(u.href)";
    $link=static function(int $page,string $text,string $label)use($url):void{echo '<a class="page-btn" href="'.$url($page).'" aria-label="'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'">'.$text.'</a>';};
    ?>
    <div class="pagination-container">
      <div class="pagination-info" role="status">Показано записей <?= $first ?>–<?= $last ?> из <?= $totalRecords ?></div>
      <div class="pagination-controls">
        <div class="per-page-selector">
          <label for="per-page-<?= $instance ?>">Записей на странице:</label>
          <select id="per-page-<?= $instance ?>" class="per-page-select" onchange="<?= htmlspecialchars($changeHandler,ENT_QUOTES,'UTF-8') ?>">
            <?php foreach([10,25] as $size): ?><option value="<?= $size ?>" <?= $size===$perPage?'selected':'' ?>><?= $size ?></option><?php endforeach; ?>
          </select>
        </div>
        <?php if($totalPages>1): ?>
        <nav class="pagination-buttons" aria-label="Страницы списка">
          <?php if($currentPage>1){$link(1,'«','Первая страница');$link($currentPage-1,'‹','Предыдущая страница');} ?>
          <?php $start=max(1,$currentPage-2);$end=min($totalPages,$currentPage+2); ?>
          <?php if($start>1){$link(1,'1','Страница 1');if($start>2)echo '<span aria-hidden="true">…</span>';} ?>
          <?php for($i=$start;$i<=$end;$i++): ?>
            <?php if($i===$currentPage): ?><span class="page-btn active" aria-current="page" aria-label="Текущая страница <?= $i ?>"><?= $i ?></span><?php else:$link($i,(string)$i,'Страница '.$i);endif; ?>
          <?php endfor; ?>
          <?php if($end<$totalPages){if($end<$totalPages-1)echo '<span aria-hidden="true">…</span>';$link($totalPages,(string)$totalPages,'Страница '.$totalPages);} ?>
          <?php if($currentPage<$totalPages){$link($currentPage+1,'›','Следующая страница');$link($totalPages,'»','Последняя страница');} ?>
        </nav>
        <?php endif; ?>
      </div>
    </div>
    <?php
}
