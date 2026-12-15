<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardMember;
use App\Models\CorporateProfile;
use App\Models\InvestmentProject;
use App\Models\InvestmentSector;
use App\Models\Notice;
use App\Models\User;
use App\Models\UserInvestment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvestmentShowcaseApiController extends Controller
{
    /**
     * GET /api/investments/showcase
     * Returns all active investment sectors, active projects (optionally filtered by sector), and tenure plans.
     */
    public function showcase(Request $request)
    {
        $sectors = InvestmentSector::active()
            ->with(['projects' => fn($q) => $q->whereIn('status', ['running', 'open'])->latest()])
            ->orderBy('id', 'asc')
            ->get();

        $activeSectorId = $request->filled('sector') ? (int) $request->sector : null;

        $projectsQuery = InvestmentProject::with('sector')
            ->whereIn('status', ['running', 'open']);

        if ($activeSectorId) {
            $projectsQuery->where('sector_id', $activeSectorId);
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $projectsQuery->where(function ($q) use ($search) {
                $q->where('project_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('project_id_code', 'like', "%{$search}%");
            });
        }

        $projects = $projectsQuery->latest()->get();

        $tenurePlans = [
            [
                'id' => '1y',
                'tag_bn' => 'স্বল্পমেয়াদি',
                'tag_en' => 'Short Term',
                'title_bn' => '১ বছর মেয়াদি প্ল্যান',
                'title_en' => '1-Year Annual Plan',
                'rate' => '~12%',
                'period_bn' => 'সম্ভাব্য বাৎসরিক',
                'period_en' => 'Est. / Year',
                'is_featured' => false,
                'features_bn' => ['বছর শেষে মূলধন ও মুনাফা নিষ্পত্তি', 'মৌসুমি কৃষি ও ট্রেডিং প্রজেক্ট', 'স্ট্যাম্প ডিড ও ডিজিটাল ড্যাশবোর্ড'],
                'features_en' => ['Annual profit & principal settlement', 'Seasonal agro & priority trading', 'Legal deed & digital dashboard'],
            ],
            [
                'id' => '3y',
                'tag_bn' => 'সবচেয়ে জনপ্রিয়',
                'tag_en' => 'Most Popular',
                'title_bn' => '৩ বছর মেয়াদি প্ল্যান',
                'title_en' => '3-Year Dividend Plan',
                'rate' => '~14%',
                'period_bn' => 'সম্ভাব্য বাৎসরিক',
                'period_en' => 'Est. / Year',
                'is_featured' => true,
                'features_bn' => ['নিয়মিত লভ্যাংশ বণ্টন সুবিধা', 'ডেইরি, মৎস্য ও গ্রিনহাউস খাত', 'মেয়াদ শেষে সম্পূর্ণ মূলধন ফেরত'],
                'features_en' => ['Periodic dividend distribution', 'Dairy, fisheries & greenhouse farms', 'Full principal settlement at maturity'],
            ],
            [
                'id' => '5y',
                'tag_bn' => 'গ্রোথ প্ল্যান',
                'tag_en' => 'Growth Plan',
                'title_bn' => '৫ বছর মেয়াদি প্ল্যান',
                'title_en' => '5-Year Growth Plan',
                'rate' => '~16%',
                'period_bn' => 'সম্ভাব্য বাৎসরিক',
                'period_en' => 'Est. / Year',
                'is_featured' => false,
                'features_bn' => ['উচ্চ প্রবৃদ্ধির খামারবাড়ি ও রিসোর্ট', 'বার্ষিক অডিট রিপোর্ট ও প্রিভিউ', 'নমিনি ও শেয়ার ট্রান্সফার সুবিধা'],
                'features_en' => ['High-growth farmhouse & eco resorts', 'Annual audit report & site visits', 'Nominee & ownership protection'],
            ],
            [
                'id' => '10y',
                'tag_bn' => 'মেগা টার্ম',
                'tag_en' => 'Mega Term',
                'title_bn' => '১০ বছর মেয়াদি প্ল্যান',
                'title_en' => '10-Year Mega Term',
                'rate' => '~18%',
                'period_bn' => 'সম্ভাব্য বাৎসরিক',
                'period_en' => 'Est. / Year',
                'is_featured' => false,
                'features_bn' => ['ল্যান্ড, প্রপার্টি ও ফ্ল্যাট ডেভেলপমেন্ট', 'দীর্ঘমেয়াদি সম্পদ মূল্য বৃদ্ধি', 'কর্পোরেট ও প্রাতিষ্ঠানিক অংশীদারিত্ব'],
                'features_en' => ['Land, property & flat development', 'Long-term asset appreciation', 'Institutional partnership priority'],
            ],
        ];

        return response()->json([
            'success' => true,
            'total_sectors' => $sectors->count(),
            'total_active_projects' => InvestmentProject::whereIn('status', ['running', 'open'])->count(),
            'sectors' => $sectors->map(fn($s) => [
                'id' => $s->id,
                'sector_no' => $s->sector_no,
                'name_en' => $s->name_en,
                'name_bn' => $s->name_bn,
                'icon' => $s->icon,
                'description' => $s->description,
                'investment_range' => $s->investment_range,
                'duration' => $s->duration,
                'profit_loss_policy' => $s->profit_loss_policy,
                'projects_count' => $s->projects->count(),
                'projects' => $s->projects->map(fn($p) => $this->formatProject($p))->values(),
            ])->values(),
            'projects' => $projects->map(fn($p) => $this->formatProject($p))->values(),
            'tenure_plans' => $tenurePlans,
        ]);
    }

    /**
     * GET /api/investments/projects/{id}
     */
    public function projectDetail($id)
    {
        $project = InvestmentProject::with('sector')->find($id);
        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'প্রকল্পটি পাওয়া যায়নি।',
            ], 404);
        }

        $related = InvestmentProject::with('sector')
            ->where('sector_id', $project->sector_id)
            ->where('id', '!=', $project->id)
            ->take(4)
            ->get()
            ->map(fn($p) => $this->formatProject($p))
            ->values();

        return response()->json([
            'success' => true,
            'project' => $this->formatProject($project),
            'related_projects' => $related,
        ]);
    }

    /**
     * POST /api/investments/projects/{id}/invest
     */
    public function investInProject(Request $request, $id)
    {
        $project = InvestmentProject::find($id);
        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'প্রকল্পটি পাওয়া যায়নি।',
            ], 404);
        }

        $user = auth('sanctum')->user()
            ?? ($request->header('X-User-Id') ? User::find($request->header('X-User-Id')) : null)
            ?? ($request->input('user_id') ? User::find($request->input('user_id')) : null);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'বিনিয়োগ করতে অনুগ্রহ করে লগইন করুন।',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1000',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'সর্বনিম্ন ১,০০০ টাকা বিনিয়োগ পরিমাণ প্রদান করুন।',
                'errors' => $validator->errors(),
            ], 422);
        }

        $amount = (float) $request->amount;

        $investment = UserInvestment::create([
            'user_id' => $user->id,
            'investment_project_id' => $project->id,
            'sector_id' => $project->sector_id,
            'amount' => $amount,
            'status' => 'pending',
            'notes' => $request->notes ?: 'Mobile App Investment Application',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'আপনার বিনিয়োগ আবেদন সফলভাবে গৃহীত হয়েছে! আমাদের টিম শীঘ্রই যাচাই করে অনুমোদন করবে।',
            'investment' => [
                'id' => $investment->id,
                'project_name' => $project->project_name,
                'amount' => $amount,
                'status' => $investment->status,
            ],
        ]);
    }

    /**
     * GET /api/investor-relations
     */
    public function investorRelations()
    {
        $profile = CorporateProfile::first();
        $boardMembers = BoardMember::orderBy('id', 'asc')->get()->map(fn($m) => [
            'id' => $m->id,
            'name' => $m->name ?? ($m->name_bn ?? $m->name_en ?? ''),
            'designation' => $m->designation ?? ($m->position ?? ''),
            'bio' => $m->bio ?? ($m->description ?? ''),
            'photo' => $m->photo ? asset($m->photo) : null,
        ]);
        $notices = Notice::latest()->take(10)->get()->map(fn($n) => [
            'id' => $n->id,
            'title' => $n->title ?? '',
            'description' => $n->description ?? '',
            'created_at' => $n->created_at?->format('d M, Y'),
        ]);

        return response()->json([
            'success' => true,
            'corporate_profile' => $profile,
            'board_members' => $boardMembers,
            'notices' => $notices,
        ]);
    }

    private function formatProject(InvestmentProject $project): array
    {
        return [
            'id' => $project->id,
            'project_id_code' => $project->project_id_code,
            'project_name' => $project->project_name,
            'sector_id' => $project->sector_id,
            'sector_name_bn' => $project->sector?->name_bn,
            'sector_name_en' => $project->sector?->name_en,
            'sector_icon' => $project->sector?->icon,
            'description' => $project->description,
            'duration' => $project->duration,
            'location' => $project->location ?? null,
            'target_amount' => (float) ($project->target_amount ?? 0),
            'collected_amount' => (float) ($project->collected_amount ?? 0),
            'min_investment' => (float) ($project->min_investment ?? 10000),
            'progress_percentage' => (int) ($project->progress_percentage ?? 0),
            'status' => $project->status,
        ];
    }
}
