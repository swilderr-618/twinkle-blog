<?php
class UserPage
{
    public $total;
    public $size;
    public $page;
    public $url;

    public function __construct($total, $size = 4, $page = 1, $query = array())
    {
        $this->total = (int)$total;
        $this->size = (int)$size;
        $this->page = max(1, (int)$page);
        $qs = http_build_query($query);
        $this->url = '?' . ($qs !== '' ? $qs . '&' : '') . 'page=';
    }

    public function offset()
    {
        $maxPage = $this->totalPage();
        $cur = min(max(1, $this->page), $maxPage);
        return ($cur - 1) * $this->size;
    }

    public function totalPage()
    {
        return max(1, (int)ceil($this->total / $this->size));
    }

    public function render()
    {
        $totalPage = $this->totalPage();
        $page = min(max(1, $this->page), $totalPage);
        $url = $this->url;

        $firstCls = $page <= 1 ? 'page-link disabled' : 'page-link';
        $prevCls  = $page <= 1 ? 'page-link disabled' : 'page-link';
        $nextCls  = $page >= $totalPage ? 'page-link disabled' : 'page-link';
        $lastCls  = $page >= $totalPage ? 'page-link disabled' : 'page-link';
        $html  = '<div class="page-bar">';
        $html .= '<a class="' . $firstCls . '" href="' . htmlspecialchars($url . '1') . '">首页</a>';
        $html .= '<a class="' . $prevCls . '" href="' . htmlspecialchars($url . max(1, $page - 1)) . '">上一页</a>';
        $html .= '<a class="' . $nextCls . '" href="' . htmlspecialchars($url . min($totalPage, $page + 1)) . '">下一页</a>';
        $html .= '<a class="' . $lastCls . '" href="' . htmlspecialchars($url . $totalPage) . '">尾页</a>';
        $html .= '<span class="page-info">（第 ' . $page . ' / ' . $totalPage . ' 页，共 ' . $this->total . ' 条）</span>';
        $html .= '</div>';

        return $html;
    }
}