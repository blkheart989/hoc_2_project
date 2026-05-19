@extends('frontend.layouts.master')

@section('title', 'My Teams - HOC Mining')
@section('description', 'View your team members - Active (invested) and Inactive (registered only)')

@section('content')
<div class="teams-container">
    
    <!-- Team Stats -->
    <div class="team-stats">
        <div class="stat-card">
            <div class="stat-value">{{ $level1Count ?? 0 }}</div>
            <div class="stat-label">Total Level 1</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $level2Count ?? 0 }}</div>
            <div class="stat-label">Level 2</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $level3Count ?? 0 }}</div>
            <div class="stat-label">Level 3</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $level4Count ?? 0 }}</div>
            <div class="stat-label">Level 4</div>
        </div>
    </div>
    
    <!-- Active Team Count for Bonus -->
    <div class="active-count-card">
        <i class="fas fa-users"></i>
        <div class="active-info">
            <span>Active Team Members (with investment)</span>
            <strong>{{ $activeTeamCount ?? 0 }} members</strong>
        </div>
        <div class="bonus-info">
            @if(($activeTeamCount ?? 0) >= 30)
                🏆 All milestones achieved!
            @elseif(($activeTeamCount ?? 0) >= 15)
                🎯 Next: 30 members = ₹1000 bonus
            @elseif(($activeTeamCount ?? 0) >= 5)
                🎯 Next: 15 members = ₹500 bonus
            @else
                🎯 Next: 5 members = ₹300 bonus
            @endif
        </div>
    </div>
    
    <!-- Level Tabs -->
    <div class="level-tabs">
        <button class="tab-btn active" onclick="showLevel(1)">Level 1 (4%)</button>
        <button class="tab-btn" onclick="showLevel(2)">Level 2 (3%)</button>
        <button class="tab-btn" onclick="showLevel(3)">Level 3 (2%)</button>
        <button class="tab-btn" onclick="showLevel(4)">Level 4 (1%)</button>
    </div>
    
    <!-- Level 1 Members (Shows Active + Inactive) -->
    <div id="level1" class="level-content active">
        <h3><i class="fas fa-users"></i> Direct Referrals - Total: {{ count($level1Members) }}</h3>
        
        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <button class="filter-btn active" onclick="filterMembers('all')">All ({{ count($level1Members) }})</button>
            <button class="filter-btn" onclick="filterMembers('active')">✅ Active ({{ $level1Members->where('member_status', 'active')->count() }})</button>
            <button class="filter-btn" onclick="filterMembers('inactive')">⏳ Inactive ({{ $level1Members->where('member_status', 'inactive')->count() }})</button>
        </div>
        
        @if(count($level1Members) > 0)
            <div class="members-list">
                <table class="members-table" id="membersTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                            <th>Investment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($level1Members as $index => $member)
                        <tr class="member-row {{ $member->member_status == 'active' ? 'active-member' : 'inactive-member' }}" data-status="{{ $member->member_status }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $member->name }}</td>
                            <td>{{ substr($member->phone, 0, 3) }}****{{ substr($member->phone, -3) }}</td>
                            <td>{{ date('d M Y', strtotime($member->created_at)) }}</td>
                            <td>
                                @if($member->member_status == 'active')
                                    <span class="status-active"><i class="fas fa-check-circle"></i> Active (Invested)</span>
                                @else
                                    <span class="status-inactive"><i class="fas fa-hourglass-half"></i> Inactive (No Investment)</span>
                                @endif
                            </td>
                            <td>
                                @if($member->member_status == 'active')
                                    <span class="investment-amount">₹{{ number_format($member->total_investment ?? 0, 2) }}</span>
                                @else
                                    <span class="no-investment">₹0.00</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Summary Box -->
            <div class="team-summary">
                <div class="summary-item active-summary">
                    <i class="fas fa-check-circle"></i> Active Members: <strong>{{ $level1Members->where('member_status', 'active')->count() }}</strong>
                </div>
                <div class="summary-item inactive-summary">
                    <i class="fas fa-hourglass-half"></i> Inactive Members: <strong>{{ $level1Members->where('member_status', 'inactive')->count() }}</strong>
                </div>
            </div>
        @else
            <div class="no-members">
                <i class="fas fa-user-plus"></i>
                <p>No direct referrals yet. Share your referral link!</p>
                <button class="share-link-btn" onclick="loadPage('{{ url('/invitation') }}')">
                    <i class="fas fa-share-alt"></i> Get Referral Link
                </button>
            </div>
        @endif
    </div>
    
    <!-- Level 2 Members -->
    <div id="level2" class="level-content">
        <h3><i class="fas fa-users"></i> Level 2 Members - {{ count($level2Members) }}</h3>
        @if(count($level2Members) > 0)
            <div class="members-list">
                <table class="members-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($level2Members as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $member->name }}</td>
                            <td>{{ substr($member->phone, 0, 3) }}****{{ substr($member->phone, -3) }}</td>
                            <td>{{ date('d M Y', strtotime($member->created_at)) }}</td>
                            <td>
                                @if($member->member_status == 'active')
                                    <span class="status-active"><i class="fas fa-check-circle"></i> Active</span>
                                @else
                                    <span class="status-inactive"><i class="fas fa-hourglass-half"></i> Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="no-members"><i class="fas fa-user-plus"></i><p>No Level 2 members yet.</p></div>
        @endif
    </div>
    
    <!-- Level 3 Members -->
    <div id="level3" class="level-content">
        <h3><i class="fas fa-users"></i> Level 3 Members - {{ count($level3Members) }}</h3>
        @if(count($level3Members) > 0)
            <div class="members-list">
                <table class="members-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($level3Members as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $member->name }}</td>
                            <td>{{ substr($member->phone, 0, 3) }}****{{ substr($member->phone, -3) }}</td>
                            <td>{{ date('d M Y', strtotime($member->created_at)) }}</td>
                            <td>
                                @if($member->member_status == 'active')
                                    <span class="status-active"><i class="fas fa-check-circle"></i> Active</span>
                                @else
                                    <span class="status-inactive"><i class="fas fa-hourglass-half"></i> Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="no-members"><i class="fas fa-user-plus"></i><p>No Level 3 members yet.</p></div>
        @endif
    </div>
    
    <!-- Level 4 Members -->
    <div id="level4" class="level-content">
        <h3><i class="fas fa-users"></i> Level 4 Members - {{ count($level4Members) }}</h3>
        @if(count($level4Members) > 0)
            <div class="members-list">
                <table class="members-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($level4Members as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $member->name }}</td>
                            <td>{{ substr($member->phone, 0, 3) }}****{{ substr($member->phone, -3) }}</td>
                            <td>{{ date('d M Y', strtotime($member->created_at)) }}</td>
                            <td>
                                @if($member->member_status == 'active')
                                    <span class="status-active"><i class="fas fa-check-circle"></i> Active</span>
                                @else
                                    <span class="status-inactive"><i class="fas fa-hourglass-half"></i> Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="no-members"><i class="fas fa-user-plus"></i><p>No Level 4 members yet.</p></div>
        @endif
    </div>
</div>

<div class="bottom-nav">
    <div class="nav-item" onclick="loadPage('{{ url('/') }}')"><i class="fas fa-home"></i><span>Home</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/mining') }}')"><i class="fas fa-hard-hat"></i><span>Mining area</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/my-investments') }}')"><i class="fas fa-chart-line"></i><span>My mining</span></div>
    <div class="nav-item active" onclick="loadPage('{{ url('/team-bonuses') }}')"><i class="fas fa-trophy"></i><span>Team Bonuses</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/profile') }}')"><i class="fas fa-user"></i><span>Me</span></div>
</div>

<style>
.teams-container { padding-bottom: 20px; }

.team-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 15px; margin-bottom: 25px; }
.team-stats .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 15px; text-align: center; color: white; }
.team-stats .stat-value { font-size: 1.8rem; font-weight: 800; }
.team-stats .stat-label { font-size: 0.7rem; opacity: 0.9; }

.active-count-card { background: white; border-radius: 20px; padding: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.active-count-card i { font-size: 2rem; color: #2CC1A0; }
.active-info { flex: 1; }
.active-info span { font-size: 0.7rem; color: #6F7D95; display: block; }
.active-info strong { font-size: 1.2rem; color: #1E293B; }
.bonus-info { font-size: 0.7rem; background: #F0F4FE; padding: 8px 12px; border-radius: 20px; color: #2266CC; }

.level-tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
.tab-btn { padding: 10px 20px; background: #F2F4F8; border: none; border-radius: 50px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.3s; }
.tab-btn.active { background: #2266CC; color: white; }

.level-content { display: none; }
.level-content.active { display: block; }

/* Filter Buttons */
.filter-buttons { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
.filter-btn { padding: 8px 16px; background: #F2F4F8; border: none; border-radius: 50px; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: 0.3s; }
.filter-btn.active { background: #2266CC; color: white; }
.filter-btn:hover { background: #2266CC; color: white; }

.members-list { overflow-x: auto; }
.members-table { width: 100%; border-collapse: collapse; background: white; border-radius: 20px; overflow: hidden; }
.members-table th, .members-table td { padding: 12px; text-align: left; border-bottom: 1px solid #f0f0f0; }
.members-table th { background: #F8FAFE; font-weight: 600; font-size: 0.8rem; color: #1E293B; }
.members-table td { font-size: 0.8rem; color: #6F7D95; }

.member-row.active-member { background: #E9F6EC; }
.member-row.inactive-member { background: #FFF8F0; }

.status-active { color: #2CC1A0; font-weight: 600; }
.status-inactive { color: #FF914D; font-weight: 600; }
.investment-amount { color: #2C6B2F; font-weight: 600; }
.no-investment { color: #FF914D; }

.team-summary { display: flex; gap: 15px; margin-top: 20px; padding: 15px; background: #F8FAFE; border-radius: 20px; justify-content: center; }
.summary-item { padding: 8px 20px; border-radius: 20px; font-size: 0.8rem; }
.active-summary { background: #E9F6EC; color: #2C6B2F; }
.inactive-summary { background: #FFF3CD; color: #856404; }

.no-members { text-align: center; padding: 40px; background: white; border-radius: 20px; color: #8C9BB0; }
.no-members i { font-size: 50px; margin-bottom: 10px; }
.share-link-btn { margin-top: 15px; background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 50px; padding: 10px 25px; color: white; cursor: pointer; }

.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; text-decoration: none; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }

@media (max-width: 600px) { 
    .team-stats { grid-template-columns: repeat(2,1fr); } 
    .members-table th, .members-table td { font-size: 0.7rem; padding: 8px; }
    .active-count-card { flex-wrap: wrap; }
    .team-summary { flex-direction: column; text-align: center; }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
function showLevel(level) {
    $('.tab-btn').removeClass('active');
    $(event.target).addClass('active');
    $('.level-content').removeClass('active');
    $('#level' + level).addClass('active');
}

function filterMembers(type) {
    // Update active button
    $('.filter-btn').removeClass('active');
    event.target.classList.add('active');
    
    // Filter rows
    if (type === 'all') {
        $('.member-row').show();
    } else if (type === 'active') {
        $('.member-row').hide();
        $('.member-row[data-status="active"]').show();
    } else if (type === 'inactive') {
        $('.member-row').hide();
        $('.member-row[data-status="inactive"]').show();
    }
}
</script>
@endsection