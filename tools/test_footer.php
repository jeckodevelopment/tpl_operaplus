<?php
declare(strict_types=1);
define('_JEXEC',1);
require __DIR__.'/../html/footer.php';
final class TestRegistry {
    public function __construct(private array $data) {}
    public function get($key,$default='') { return ($this->data[$key]??'') === '' ? $default : $this->data[$key]; }
}
function check(bool $ok,string $message){if(!$ok)throw new RuntimeException($message);}
$empty=opFooterValues(new TestRegistry([]));
check(!opFooterHasDetails($empty)&&opFooterDetailsHtml($empty)===''&&$empty['footerText']==='','Missing settings');
$blank=opFooterValues(new TestRegistry(['footerHeading'=>'','footerTaxId'=>' ','footerAddress'=>'','footerEmail'=>'','footerPec'=>'bad','footerText'=>' ']));
check($blank===$empty,'Blank settings must be hidden');
$v=opFooterValues(new TestRegistry(['footerHeading'=>'<Opera>','footerAddress'=>'','footerTaxId'=>'123','footerEmail'=>'info@example.invalid','footerPec'=>'','footerText'=>'Claim']));
$out=opFooterDetailsHtml($v);
check(opFooterHasDetails($v)&&str_contains($out,'&lt;Opera&gt;')&&str_contains($out,'C.F. 123')&&str_contains($out,'mailto:info@example.invalid'),'Saved fields not preserved or escaped');
check(!str_contains($out,'Sede legale')&&!str_contains($out,'PEC:')&&$v['footerText']==='Claim','Empty rows or claim regression');
echo "Optional footer settings, email validation and escaping OK\n";
