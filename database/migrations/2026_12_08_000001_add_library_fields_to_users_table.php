<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::table('users', function(Blueprint $t){$t->string('username')->unique()->after('name');$t->string('role')->default('member')->after('password');$t->string('status')->default('active')->after('role');$t->string('phone')->nullable()->after('status');$t->string('member_code')->nullable()->unique()->after('phone');});} public function down(): void {Schema::table('users',function(Blueprint $t){$t->dropUnique(['username']);$t->dropUnique(['member_code']);$t->dropColumn(['username','role','status','phone','member_code']);});} };
