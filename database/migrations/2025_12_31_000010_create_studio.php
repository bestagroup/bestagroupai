<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
//        Schema::create('sessions',function(Blueprint $t){
//            $t->string('id')->primary();
//            $t->foreignId('user_id')->nullable()->index();
//            $t->string('ip_address',45)->nullable();
//            $t->text('user_agent')->nullable();
//            $t->longText('payload');
//            $t->integer('last_activity')->index();
//        });
        foreach(['cache'=>'value','cache_locks'=>'owner'] as $name=>$col)
            Schema::create($name,function(Blueprint $t)use($col){
                $t->string('key')->primary(); $t->mediumText($col); $t->integer('expiration')->index();
            });
        Schema::create('media',function(Blueprint $t){
            $t->id(); $t->string('path')->unique(); $t->string('alt');
            $t->boolean('managed')->default(true); $t->timestamps();
        });
        Schema::create('contents',function(Blueprint $t){
            $t->id(); $t->string('kind',24); $t->string('slug',120); $t->unique(['kind','slug']);
            $t->string('title'); $t->text('summary')->nullable(); $t->longText('body')->nullable();
            $t->string('meta_title')->nullable(); $t->string('meta_description')->nullable();
            $t->string('group',30)->nullable()->index(); $t->string('link')->nullable();
            $t->foreignId('media_id')->nullable()->constrained('media')->restrictOnDelete();
            $t->foreignId('category_id')->nullable()->constrained('contents')->restrictOnDelete();
            $t->boolean('concept')->default(true); $t->boolean('fixed')->default(false);
            $t->unsignedInteger('position')->default(100); $t->string('status',20)->default('draft');
            $t->dateTime('published_at')->nullable(); $t->timestamps();
            $t->index(['kind','status','published_at']);
        });
        Schema::create('settings',function(Blueprint $t){
            $t->id(); $t->string('phone')->nullable(); $t->string('email')->nullable();
            $t->string('address')->nullable(); $t->timestamps();
        });
        Schema::create('briefs',function(Blueprint $t){
            $t->id(); $t->uuid('token')->unique(); $t->string('digest',64);
            $t->string('code',32)->unique(); $t->string('kind',24)->index();
            $t->string('name'); $t->string('company')->nullable(); $t->string('phone',40)->index();
            $t->string('email')->nullable(); $t->string('service',120)->nullable()->index();
            if(Schema::getConnection()->getDriverName()==='sqlite') $t->string('budget',24)->nullable();
            else $t->decimal('budget',24,0)->nullable(); $t->string('timeline')->nullable();
            $t->text('details')->nullable(); $t->json('answers'); $t->unsignedSmallInteger('version')->default(1);
            $t->dateTime('consented_at'); $t->timestamps(); $t->index('created_at');
        });
        Schema::create('attachments',function(Blueprint $t){
            $t->id(); $t->foreignId('brief_id')->constrained()->restrictOnDelete();
            $t->string('path')->unique(); $t->string('mime',64); $t->unsignedInteger('bytes');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach(['attachments','briefs','settings','contents','media','cache_locks','cache','sessions'] as $table)
            Schema::dropIfExists($table);
    }
};
