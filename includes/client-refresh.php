<?php
// Idempotent release data upgrade; invoked only by the CLI or an authorized release task.
require_once __DIR__.'/cms.php';
function client_refresh_apply(): array {
$images=json_decode(file_get_contents(__DIR__.'/../database/client-2026-images.json'),true,512,JSON_THROW_ON_ERROR);
$photos=[
 'white-onion-flakes'=>['white-onion-flakes'],'white-onion-chopped'=>['white-onion-chopped'],'white-onion-minced'=>['white-onion-minced'],'white-onion-powder'=>['white-onion-powder'],
 'jeera-cumin-seeds'=>['cumin-seeds','cumin-overhead','cumin-spoon','cumin-bowl'],
 'isabgul-psyllium-husk'=>['psyllium-husk','psyllium-bowl','psyllium-closeup'],
 'green-cardamom'=>['green-cardamom','cardamom-dark','cardamom-scoop','cardamom-closeup','cardamom-bowls','cardamom-pods'],
 'fried-onion'=>['fried-onion','fried-onion-pile','fried-onion-closeup','fried-onion-spoon'],
 'moringa-powder'=>['moringa-powder','moringa-closeup','moringa-blue'],
 'bold-peanuts'=>['bold-peanuts','peanuts-closeup'],'java-peanuts'=>['java-peanuts'],
 'blanched-peanuts'=>['blanched-peanuts','blanched-peanuts-sack'],
];
$posts=[
 ['slug'=>'choosing-dehydrated-onion-and-garlic','title'=>'Choosing the right form of dehydrated onion and garlic','label'=>'PRODUCT GUIDE','image'=>$images['ingredients-sunlight'],'excerpt'=>'Flakes, chopped, minced, granules or powder: a practical starting point for your ingredient enquiry.','text'=>"## Start with the form your recipe needs\n\nOur dehydrated onion and garlic collection includes several product forms. Before requesting a quotation, tell us which ingredient and form you are looking for.\n\n## Browse the collection\n\nWhite, red and pink onion are listed separately in our catalogue. Garlic has its own range. Each product page includes the available description, specifications and packing information so you can compare the listed options.\n\n## Share the details that matter\n\nInclude the product name, required quantity, destination country and preferred packing. If your business has a specification sheet, mention it in your enquiry so our team can discuss the requirement with you.\n\n## Confirm before ordering\n\nUse the catalogue as a starting point. Ask our team to confirm the specification, packing and current quotation for your order."],
 ['slug'=>'cumin-and-cardamom-product-guide','title'=>'A closer look at our cumin and green cardamom','label'=>'INDIAN SPICES','image'=>$images['cumin-overhead'],'excerpt'=>'Find the spice you need and prepare a clear enquiry for our team.','text'=>"## Two spices in our collection\n\nCumin seeds and green cardamom are part of the Parthvi Exim Indian spices collection. Both have dedicated product pages with their listed product details and packing options.\n\n## Go directly to the product\n\nUse the Our Products menu to open Cumin Seeds or Green Cardamom directly. You can also browse the Indian Spices category to compare both products in one place.\n\n## Preparing your enquiry\n\nTell us which spice you need, your quantity and your delivery destination. Include any particular grade, packing or specification requirement so we can discuss a suitable quotation.\n\n## Talk to our ingredient desk\n\nThe contact form connects your enquiry to our team. For a product-specific enquiry, use the quotation button on that product page."],
 ['slug'=>'preparing-your-ingredient-enquiry','title'=>'What to include in your next ingredient enquiry','label'=>'BUYER NOTES','image'=>$images['ingredients-selection'],'excerpt'=>'A few clear details help us understand your product, quantity and packing requirements.','text'=>"## Choose your ingredient\n\nOur collection brings together dehydrated vegetables, Indian spices, peanuts and natural ingredients. Start with a product page or download the catalogue to see the listed range.\n\n## Tell us the quantity and destination\n\nAdd the product name, required quantity and destination country. These details give our team a useful starting point when responding to your enquiry.\n\n## Mention packing and specifications\n\nIf you need a particular packing format or have your own specification requirements, include those details in the message. Our team can then confirm what is suitable for your order.\n\n## Keep your contact details complete\n\nUse an email address and phone number where we can reach you. The enquiry form also has a company field and space for your requirements. You can contact us by email or WhatsApp as well."],
];
$db=cms_db();$db->beginTransaction();$count=0;
try{
 foreach(content_schema() as $slug=>$fields){
  $row=cms_page($slug);$data=$row['data'];$existing=$data['fields']??[];
  foreach($fields as $key=>$field)if(!isset($existing[$key]))$existing[$key]=$field;
  if(empty($data['_client_refresh_v1'])){
   $changes=match($slug){'index'=>['hero_main_image'=>$images['banner-spices'],'hero_main_alt'=>'Indian spices and agricultural ingredients from Parthvi Exim','company_image'=>$images['ingredients-sunlight'],'company_image_alt'=>'A selection of Indian ingredients in bowls'],'about'=>['intro_image'=>$images['ingredients-sunlight'],'intro_image_alt'=>'Indian spices, powders and agricultural ingredients'],'site'=>['catalogue_file'=>'assets/documents/parthvi-exim-product-catalogue-2026.pdf'],default=>[]};
   foreach($changes as $key=>$value)if(isset($existing[$key]))$existing[$key]['value']=$value;
   $data['_client_refresh_v1']=true;
  }
  if($slug==='about'&&!is_file(__DIR__.'/../'.($existing['founder_image']['value']??'')))$existing['founder_image']['value']='assets/images/catalogue/founder-dhruvi-mavani.webp';
  $data['fields']=$existing;
  if($slug==='blogs'){$data['title']=$data['title']??'Our Blogs';$data['description']=$data['description']??'Ingredient guides and product notes from Parthvi Exim.';}
  if($row['version']){if($data!==$row['data'])$db->prepare('UPDATE pages SET data=?,version=version+1 WHERE slug=?')->execute([json_encode(cms_mark_modified($row['data'],$data),JSON_THROW_ON_ERROR),$slug]);}
  else $db->prepare('INSERT INTO pages(slug,data,version) VALUES(?,?,1)')->execute([$slug,json_encode(cms_mark_modified([],$data),JSON_THROW_ON_ERROR)]);
 }
 $byCategory=[];
 foreach(cms_records('products',false) as $r){$d=$r['data'];
  if(isset($photos[$d['slug']])&&empty($d['_client_images_v1'])){
   $selection=array_map(fn($key)=>$images[$key],$photos[$d['slug']]);$d['image']=array_shift($selection);$d['gallery']=$selection;
   [$d['imageWidth'],$d['imageHeight']]=getimagesize(__DIR__.'/../'.$d['image']);$d['_client_images_v1']=true;$d=cms_mark_modified($r['data'],$d);
   $db->prepare('UPDATE records SET data=?,version=version+1 WHERE id=?')->execute([json_encode($d,JSON_THROW_ON_ERROR),$r['id']]);$count++;
  }
  if(!isset($byCategory[$d['category']]))$byCategory[$d['category']]=$d['image'];
 }
 foreach(cms_records('categories',false) as $r){$d=$r['data'];if(empty($d['_client_images_v1'])&&isset($byCategory[$d['name']])){$d['image']=$byCategory[$d['name']];$d['_client_images_v1']=true;$d=cms_mark_modified($r['data'],$d);$db->prepare('UPDATE records SET data=?,version=version+1 WHERE id=?')->execute([json_encode($d,JSON_THROW_ON_ERROR),$r['id']]);}}
 $slugs=array_column(array_column(cms_records('blogs',false),'data'),'slug');
 foreach($posts as $i=>$post){if(in_array($post['slug'],$slugs,true))continue;$post+=['image_alt'=>$post['title'],'seo_title'=>'','seo_description'=>'','published_at'=>gmdate('c'),'_updated_at'=>gmdate('c')];$db->prepare("INSERT INTO records(type,data,position,published) VALUES('blogs',?,?,1)")->execute([json_encode($post,JSON_THROW_ON_ERROR),$i]);}
 $db->commit();return ['products_updated'=>$count,'products_published'=>count(cms_records('products')),'articles_published'=>count(cms_records('blogs'))];
}catch(Throwable $e){$db->rollBack();throw $e;}

}
