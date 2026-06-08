<?php
// Calculate Stats
$totalProjects = count($projects);
$activeProjects = 0;
$draftProjects = [];
foreach ($projects as $proj) {
    if ($proj->project_status) {
        $activeProjects++;
    } else {
        $draftProjects[] = $proj;
    }
}

$totalCourses = count($courses);

$totalPosts = 0;
$publishedPosts = 0;
foreach ($posts as $blogPosts) {
    $totalPosts += count($blogPosts);
    foreach ($blogPosts as $post) {
        if ($post->publish_state === 'published') {
            $publishedPosts++;
        }
    }
}

$unreadMessages = 0;
$recentMessages = [];
foreach ($messages as $msg) {
    if (!$msg->is_read) {
        $unreadMessages++;
    }
    if (count($recentMessages) < 3) {
        $recentMessages[] = $msg;
    }
}

$portfolioUrl = url('/' . auth()->user()->username);
?>

<div style="display: flex; flex-direction: column; gap: 2rem;">
    <!-- Welcome Row -->
    <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="margin: 0 0 0.5rem 0; font-size: 1.5rem;">Welcome back, {{ auth()->user()->username }}! 👋</h2>
            <p style="margin: 0; color: #64748b;">Here is what's happening with your portfolio today.</p>
        </div>
        <div style="background: #f8fafc; padding: 1rem 1.5rem; border-radius: 6px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; max-width: 100%;">
            <div style="flex: 1; min-width: 0;">
                <div style="font-size: 0.8rem; text-transform: uppercase; color: #64748b; font-weight: 600; margin-bottom: 0.25rem;">Your Live Portfolio</div>
                <a href="{{ $portfolioUrl }}" target="_blank" style="color: #3b82f6; text-decoration: none; font-weight: 500; font-family: monospace; word-break: break-all; display: block;">{{ $portfolioUrl }}</a>
            </div>
            <a href="{{ $portfolioUrl }}" target="_blank" class="btn btn-primary" style="padding: 0.5rem 1rem; white-space: nowrap;">View Live</a>
        </div>
    </div>

    <!-- Metrics Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <!-- Projects Card -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #3b82f6;">
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Total Projects</div>
            <div style="font-size: 2.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">{!! $totalProjects !!}</div>
            <div style="font-size: 0.85rem; color: #64748b;">
                <span style="color: #10b981; font-weight: 600;">{!! $activeProjects !!} Active</span> &bull; {!! $totalProjects - $activeProjects !!} Drafts
            </div>
        </div>

        <!-- Blog Posts Card -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #8b5cf6;">
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Blog Posts</div>
            <div style="font-size: 2.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">{!! $totalPosts !!}</div>
            <div style="font-size: 0.85rem; color: #64748b;">
                <span style="color: #10b981; font-weight: 600;">{!! $publishedPosts !!} Published</span> &bull; {!! $totalPosts - $publishedPosts !!} Drafts
            </div>
        </div>

        <!-- Courses Card -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #f59e0b;">
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Courses</div>
            <div style="font-size: 2.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">{!! $totalCourses !!}</div>
            <div style="font-size: 0.85rem; color: #64748b;">
                Active curriculum modules
            </div>
        </div>

        <!-- Messages Card -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid {!! $unreadMessages > 0 ? '#ef4444' : '#10b981' !!};">
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Unread Messages</div>
            <div style="font-size: 2.5rem; font-weight: 700; color: {!! $unreadMessages > 0 ? '#ef4444' : '#0f172a' !!}; margin-bottom: 0.5rem;">{!! $unreadMessages !!}</div>
            <div style="font-size: 0.85rem; color: #64748b;">
                {!! count($messages) !!} total messages received
            </div>
        </div>
    </div>

    <!-- Bottom Row: Quick Actions & Recent Activity -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
        
        <!-- Quick Actions -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin: 0 0 1.5rem 0; font-size: 1.1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem;">Quick Actions</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <a href="{{ route('user.projects.create') }}" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #0f172a; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.borderColor='#bfdbfe';" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0';">
                    <span style="font-size: 1.5rem;">📁</span>
                    New Project
                </a>
                @if(count($blogs) > 0)
                    <a href="{{ route('user.posts.create') }}" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #0f172a; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.borderColor='#bfdbfe';" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0';">
                        <span style="font-size: 1.5rem;">✍️</span>
                        Write Post
                    </a>
                @else
                    <button disabled style="opacity: 0.5; cursor: not-allowed; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; color: #0f172a; font-weight: 500;" title="You must create a Blog Feed first">
                        <span style="font-size: 1.5rem;">✍️</span>
                        Write Post
                    </button>
                @endif
                <a href="{{ route('user.media.create') }}" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #0f172a; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.borderColor='#bfdbfe';" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0';">
                    <span style="font-size: 1.5rem;">🖼️</span>
                    Upload Media
                </a>
                <a href="{{ route('dashboard', ['page' => 'profile']) }}" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #0f172a; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.borderColor='#bfdbfe';" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0';">
                    <span style="font-size: 1.5rem;">⚙️</span>
                    Edit Profile
                </a>
            </div>
        </div>

        <!-- Recent Activity / Attention Needed -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            
            <!-- Inbox Snapshot -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem; margin-bottom: 1rem;">
                    <h3 style="margin: 0; font-size: 1.1rem;">Recent Messages</h3>
                    <a href="{{ route('user.messages.index') }}" style="color: #3b82f6; text-decoration: none; font-size: 0.9rem;">View All</a>
                </div>
                
                @if(empty($recentMessages))
                    <div style="text-align: center; color: #64748b; padding: 1rem 0;">Inbox is empty.</div>
                @else
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach($recentMessages as $msg)
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 0.75rem; background: {!! !$msg->is_read ? '#eff6ff' : '#f8fafc' !!}; border-radius: 6px; border: 1px solid {!! !$msg->is_read ? '#bfdbfe' : '#e2e8f0' !!};">
                                <div>
                                    <div style="font-weight: {!! !$msg->is_read ? '700' : '500' !!}; color: #0f172a; margin-bottom: 0.25rem;">{{ $msg->sender_name }}</div>
                                    <div style="font-size: 0.85rem; color: #64748b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 200px;">
                                        {{ $msg->subject ?: 'No Subject' }}
                                    </div>
                                </div>
                                <div style="font-size: 0.75rem; color: #94a3b8; white-space: nowrap;">
                                    {{ date('M j', strtotime($msg->created_at)) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Drafts Reminder -->
            @if(!empty($draftProjects))
            <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #f59e0b;">
                <h3 style="margin: 0 0 1rem 0; font-size: 1.1rem; color: #b45309;">Drafts Needing Attention</h3>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @foreach(array_slice($draftProjects, 0, 2) as $draft)
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.95rem; color: #475569;">{{ $draft->name }}</span>
                            <a href="{{ route('user.projects.edit', $draft->id) }}" style="font-size: 0.85rem; color: #3b82f6; text-decoration: none;">Continue Editing</a>
                        </div>
                    @endforeach
                    @if(count($draftProjects) > 2)
                        <div style="font-size: 0.85rem; color: #94a3b8; margin-top: 0.5rem;">+ {!! count($draftProjects) - 2 !!} more drafted projects...</div>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
